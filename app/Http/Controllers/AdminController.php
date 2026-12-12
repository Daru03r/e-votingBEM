<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Candidate;
use App\Models\ElectionSetting;
use App\Models\User;
use App\Models\Vote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    // Halaman Utama Admin: Rekap Suara, Kandidat, DPT, Pengaturan & Audit Log
    public function index(Request $request)
    {
        $candidates = Candidate::withCount('votes')
            ->orderBy('nomor_urut', 'asc')
            ->get();

        $totalVotes = Vote::count();
        $totalVoters = User::where('role', 'user')->count();
        $votedCount = User::where('role', 'user')->where('has_voted', true)->count();
        $notVotedCount = max(0, $totalVoters - $votedCount);
        $participationRate = $totalVoters > 0 ? round(($votedCount / $totalVoters) * 100, 1) : 0.0;

        $hasKelasJurusan = Schema::hasColumns('users', ['kelas', 'jurusan']);

        $search = trim((string) $request->query('q', ''));
        $statusFilter = $request->query('status', 'all');
        $jurusanFilter = $request->query('jurusan', 'all');
        $kelasFilter = $request->query('kelas', 'all');

        $votersQuery = User::where('role', 'user')
            ->when($search !== '', function ($query) use ($search, $hasKelasJurusan) {
                $query->where(function ($sub) use ($search, $hasKelasJurusan) {
                    $sub->where('nim', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%");
                    if ($hasKelasJurusan) {
                        $sub->orWhere('kelas', 'like', "%{$search}%");
                    }
                });
            })
            ->when($statusFilter === 'voted', fn ($q) => $q->where('has_voted', true))
            ->when($statusFilter === 'not_voted', fn ($q) => $q->where('has_voted', false))
            ->when($hasKelasJurusan && $jurusanFilter !== 'all' && $jurusanFilter !== '', function ($q) use ($jurusanFilter) {
                $q->where('jurusan', $jurusanFilter);
            })
            ->when($hasKelasJurusan && $kelasFilter !== 'all' && $kelasFilter !== '', function ($q) use ($kelasFilter) {
                $q->where('kelas', $kelasFilter);
            })
            ->orderBy('nim', 'asc');

        $voters = $votersQuery->paginate(15)->withQueryString();

        $jurusanStats = collect();
        $kelasStats = collect();
        $kelasList = collect();

        if ($hasKelasJurusan) {
            $allStudents = User::where('role', 'user')->get(['jurusan', 'kelas', 'has_voted']);

            $jurusanStats = collect(User::JURUSAN_OPTIONS)->map(function (string $jurusan) use ($allStudents) {
                $items = $allStudents->where('jurusan', $jurusan);
                $total = $items->count();
                $voted = $items->where('has_voted', true)->count();

                return [
                    'jurusan' => $jurusan,
                    'total' => $total,
                    'voted' => $voted,
                    'not_voted' => max(0, $total - $voted),
                    'rate' => $total > 0 ? round(($voted / $total) * 100, 1) : 0.0,
                ];
            });

            $kelasStats = $allStudents
                ->groupBy(fn ($u) => ($u->jurusan ?: 'Belum Diisi').'||'.($u->kelas ?: 'Belum Diisi'))
                ->map(function ($group, $key) {
                    [$jurusan, $kelas] = explode('||', $key);
                    $total = $group->count();
                    $voted = $group->where('has_voted', true)->count();

                    return [
                        'jurusan' => $jurusan,
                        'kelas' => $kelas,
                        'total' => $total,
                        'voted' => $voted,
                        'not_voted' => max(0, $total - $voted),
                        'rate' => $total > 0 ? round(($voted / $total) * 100, 1) : 0.0,
                    ];
                })
                ->sortBy(['jurusan', 'kelas'])
                ->values();

            $kelasList = $allStudents->pluck('kelas')
                ->filter()
                ->unique(fn ($k) => mb_strtolower((string) $k))
                ->sort()
                ->values();
        }

        $electionSetting = ElectionSetting::current();
        $votingStatus = $electionSetting->votingStatus();
        $auditLogs = Schema::hasTable('audit_logs')
            ? AuditLog::with('admin')->latest()->limit(25)->get()
            : collect();

        return view('admin.dashboard', compact(
            'candidates',
            'totalVotes',
            'totalVoters',
            'votedCount',
            'notVotedCount',
            'participationRate',
            'voters',
            'search',
            'statusFilter',
            'jurusanFilter',
            'kelasFilter',
            'jurusanStats',
            'kelasStats',
            'kelasList',
            'electionSetting',
            'votingStatus',
            'auditLogs'
        ));
    }

    // Tambah Kandidat Baru
    public function storeCandidate(Request $request)
    {
        $validated = $request->validate([
            'nomor_urut' => ['required', 'integer', 'min:1', 'unique:candidates,nomor_urut'],
            'ketua_name' => ['required', 'string', 'max:255'],
            'wakil_name' => ['required', 'string', 'max:255'],
            'visi' => ['required', 'string'],
            'misi' => ['required', 'string'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'nomor_urut.unique' => 'Nomor urut tersebut sudah digunakan kandidat lain.',
            'photo.image' => 'File harus berupa gambar.',
            'photo.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
            'photo.uploaded' => 'Foto gagal diunggah. Pastikan ukuran foto tidak melebihi batas server (maksimal 2 MB).',
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('candidates', 'public');
        }

        $candidate = Candidate::create([
            'nomor_urut' => $validated['nomor_urut'],
            'ketua_name' => $validated['ketua_name'],
            'wakil_name' => $validated['wakil_name'],
            'visi' => $validated['visi'],
            'misi' => $validated['misi'],
            'photo' => $photoPath,
        ]);

        AuditLog::record(
            $request->user(),
            'candidate.created',
            "Menambahkan Paslon No. {$candidate->formattedNumber()} ({$candidate->ketua_name} & {$candidate->wakil_name}).",
            $candidate
        );

        return redirect()->route('admin.dashboard', ['tab' => 'kandidat'])
            ->with('success', 'Kandidat baru berhasil ditambahkan dan langsung tampil di halaman Dashboard & Voting.');
    }

    // Ganti / Edit Data Kandidat (Foto, Nama, Visi, Misi, Nomor Urut)
    public function updateCandidate(Request $request, Candidate $candidate)
    {
        $validated = $request->validate([
            'nomor_urut' => ['required', 'integer', 'min:1', 'unique:candidates,nomor_urut,'.$candidate->id],
            'ketua_name' => ['required', 'string', 'max:255'],
            'wakil_name' => ['required', 'string', 'max:255'],
            'visi' => ['required', 'string'],
            'misi' => ['required', 'string'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_photo' => ['nullable', 'boolean'],
        ], [
            'nomor_urut.unique' => 'Nomor urut tersebut sudah dipakai kandidat lain.',
            'photo.image' => 'File harus berupa gambar.',
            'photo.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
            'photo.uploaded' => 'Foto gagal diunggah. Pastikan ukuran foto tidak melebihi batas server (maksimal 2 MB).',
        ]);

        $photoPath = $candidate->photo;

        if ($request->boolean('remove_photo') && $photoPath) {
            Storage::disk('public')->delete($photoPath);
            $photoPath = null;
        }

        if ($request->hasFile('photo')) {
            if ($photoPath) {
                Storage::disk('public')->delete($photoPath);
            }
            $photoPath = $request->file('photo')->store('candidates', 'public');
        }

        $candidate->update([
            'nomor_urut' => $validated['nomor_urut'],
            'ketua_name' => $validated['ketua_name'],
            'wakil_name' => $validated['wakil_name'],
            'visi' => $validated['visi'],
            'misi' => $validated['misi'],
            'photo' => $photoPath,
        ]);

        AuditLog::record(
            $request->user(),
            'candidate.updated',
            "Memperbarui Paslon No. {$candidate->formattedNumber()} ({$candidate->ketua_name} & {$candidate->wakil_name}).",
            $candidate
        );

        return redirect()->route('admin.dashboard', ['tab' => 'kandidat'])
            ->with('success', 'Data Paslon No. '.$candidate->nomor_urut.' berhasil diperbarui.');
    }

    // Hapus Kandidat
    public function destroyCandidate(Request $request, Candidate $candidate)
    {
        if ($candidate->photo) {
            Storage::disk('public')->delete($candidate->photo);
        }

        $nomor = $candidate->nomor_urut;
        $label = $candidate->formattedNumber()." ({$candidate->ketua_name} & {$candidate->wakil_name})";
        $candidateId = $candidate->id;
        $candidate->delete();

        AuditLog::record(
            $request->user(),
            'candidate.deleted',
            "Menghapus Paslon No. {$label} (ID {$candidateId})."
        );

        return redirect()->route('admin.dashboard', ['tab' => 'kandidat'])
            ->with('success', 'Paslon No. '.$nomor.' berhasil dihapus dari halaman Dashboard & Voting.');
    }

    // Perbarui Pengaturan Jadwal & Status Pemilihan
    public function updateSettings(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'institution_name' => ['nullable', 'string', 'max:255'],
            'organizer_name' => ['nullable', 'string', 'max:255'],
            'period' => ['nullable', 'string', 'max:100'],
            'is_voting_open' => ['nullable', 'boolean'],
            'voting_start_at' => ['nullable', 'date'],
            'voting_end_at' => ['nullable', 'date', 'after:voting_start_at'],
        ], [
            'title.required' => 'Judul pemilihan wajib diisi.',
            'voting_end_at.after' => 'Waktu selesai pemilihan harus lebih akhir dari waktu mulai.',
        ]);

        $setting = ElectionSetting::current();
        $payload = [
            'title' => $validated['title'],
            'is_voting_open' => $request->boolean('is_voting_open'),
            'voting_start_at' => $validated['voting_start_at'] ?? null,
            'voting_end_at' => $validated['voting_end_at'] ?? null,
        ];

        if (Schema::hasColumns('election_settings', ['institution_name', 'organizer_name', 'period'])) {
            $payload['institution_name'] = trim((string) ($validated['institution_name'] ?? '')) ?: ElectionSetting::DEFAULT_INSTITUTION;
            $payload['organizer_name'] = trim((string) ($validated['organizer_name'] ?? '')) ?: ElectionSetting::DEFAULT_ORGANIZER;
            $payload['period'] = trim((string) ($validated['period'] ?? '')) ?: ElectionSetting::DEFAULT_PERIOD;
        }

        $setting->update($payload);

        $statusLabel = $setting->is_voting_open ? 'Dibuka' : 'Ditutup';
        AuditLog::record(
            $request->user(),
            'election.updated',
            "Memperbarui pengaturan pemilihan \"{$setting->title}\" ({$setting->periodLabel()} • Status bilik: {$statusLabel}).",
            $setting
        );

        return redirect()->route('admin.dashboard', ['tab' => 'pengaturan'])
            ->with('success', 'Pengaturan dan jadwal pemilihan berhasil disimpan.');
    }

    // Reset Seluruh Suara untuk Persiapan Periode Pemilihan Berikutnya
    public function resetElectionVotes(Request $request)
    {
        $request->validate([
            'confirm_reset' => ['accepted'],
            'admin_password' => ['required', 'current_password'],
        ], [
            'confirm_reset.accepted' => 'Centang kotak konfirmasi terlebih dahulu sebelum mereset seluruh suara.',
            'admin_password.required' => 'Masukkan password admin untuk mengonfirmasi reset periode.',
            'admin_password.current_password' => 'Password admin yang dimasukkan tidak sesuai.',
        ]);

        $deletedVotes = 0;

        DB::transaction(function () use (&$deletedVotes) {
            $deletedVotes = Vote::count();
            Vote::query()->delete();
            User::where('role', 'user')->update(['has_voted' => false]);
        });

        AuditLog::record(
            $request->user(),
            'election.votes_reset_all',
            "Mereset seluruh perolehan suara ({$deletedVotes} suara) dan membuka kembali seluruh akun DPT untuk periode baru."
        );

        return redirect()->route('admin.dashboard', ['tab' => 'pengaturan'])
            ->with('success', "Seluruh suara ({$deletedVotes} suara) berhasil di-reset dan hak pilih DPT dibuka kembali.");
    }

    // Export Rekapitulasi Suara ke CSV
    public function exportResults(Request $request)
    {
        $candidates = Candidate::withCount('votes')->orderBy('nomor_urut', 'asc')->get();
        $totalVotes = $candidates->sum('votes_count');
        $filename = 'rekap-suara-evoting-'.now()->format('Ymd-His').'.csv';

        AuditLog::record($request->user(), 'report.exported_results', 'Mengunduh rekapitulasi hasil suara (CSV).');

        return response()->streamDownload(function () use ($candidates, $totalVotes) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['Nomor Urut', 'Calon Ketua', 'Calon Wakil', 'Jumlah Suara', 'Persentase (%)']);

            foreach ($candidates as $candidate) {
                $percentage = $totalVotes > 0 ? round(($candidate->votes_count / $totalVotes) * 100, 2) : 0;
                fputcsv($handle, [
                    $candidate->formattedNumber(),
                    $candidate->ketua_name,
                    $candidate->wakil_name,
                    $candidate->votes_count,
                    $percentage,
                ]);
            }

            fputcsv($handle, ['', '', 'Total Suara Sah', $totalVotes, $totalVotes > 0 ? 100 : 0]);
            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    // Export Daftar Pemilih Tetap (DPT) ke CSV
    public function exportVoters(Request $request)
    {
        $voters = User::where('role', 'user')->orderBy('nim', 'asc')->get();
        $filename = 'daftar-pemilih-tetap-'.now()->format('Ymd-His').'.csv';

        AuditLog::record($request->user(), 'report.exported_voters', 'Mengunduh daftar status pemilih DPT (CSV).');

        return response()->streamDownload(function () use ($voters) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['NIM', 'Nama Mahasiswa', 'Kelas', 'Jurusan', 'Status Hak Suara']);

            foreach ($voters as $voter) {
                fputcsv($handle, [
                    $voter->nim,
                    $voter->name,
                    $voter->kelas ?? '-',
                    $voter->jurusan ?? '-',
                    $voter->has_voted ? 'Sudah Memilih' : 'Belum Memilih',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    // Halaman Cetak Berita Acara & Rekap Resmi KPUM
    public function report()
    {
        $candidates = Candidate::withCount('votes')->orderBy('nomor_urut', 'asc')->get();
        $totalVotes = Vote::count();
        $totalVoters = User::where('role', 'user')->count();
        $votedCount = User::where('role', 'user')->where('has_voted', true)->count();
        $notVotedCount = max(0, $totalVoters - $votedCount);
        $participationRate = $totalVoters > 0 ? round(($votedCount / $totalVoters) * 100, 1) : 0.0;
        $electionSetting = ElectionSetting::current();

        return view('admin.report', compact(
            'candidates',
            'totalVotes',
            'totalVoters',
            'votedCount',
            'notVotedCount',
            'participationRate',
            'electionSetting'
        ));
    }
}
