<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\User;
use App\Models\Vote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AdminVoterController extends Controller
{
    // Tambah Pemilih (DPT) Baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nim' => ['required', 'string', 'max:50', 'unique:users,nim'],
            'name' => ['required', 'string', 'max:255'],
            'kelas' => ['required', 'string', 'max:50'],
            'jurusan' => ['required', 'string', Rule::in(User::JURUSAN_OPTIONS)],
            'password' => ['nullable', 'string', 'min:6'],
        ], [
            'nim.required' => 'NIM wajib diisi.',
            'nim.unique' => 'NIM tersebut sudah terdaftar dalam DPT.',
            'name.required' => 'Nama mahasiswa wajib diisi.',
            'kelas.required' => 'Kelas wajib diisi.',
            'jurusan.required' => 'Jurusan wajib dipilih.',
            'jurusan.in' => 'Jurusan harus Teknik Informatika atau Sistem Informasi.',
            'password.min' => 'Password minimal 6 karakter.',
        ]);

        $plainPassword = filled($validated['password'] ?? null)
            ? $validated['password']
            : $validated['nim'];

        $voter = User::create([
            'nim' => trim($validated['nim']),
            'name' => trim($validated['name']),
            'kelas' => strtoupper(trim($validated['kelas'])),
            'jurusan' => $validated['jurusan'],
            'password' => Hash::make($plainPassword),
            'role' => 'user',
            'has_voted' => false,
        ]);

        AuditLog::record(
            $request->user(),
            'voter.created',
            "Menambahkan pemilih {$voter->name} ({$voter->nim} • {$voter->kelas} / {$voter->jurusan}) ke DPT.",
            $voter
        );

        return redirect()->route('admin.dashboard', ['tab' => 'dpt'])
            ->with('success', "Pemilih {$voter->name} ({$voter->nim}) berhasil ditambahkan ke DPT.");
    }

    // Edit Data Pemilih
    public function update(Request $request, User $user)
    {
        if ($user->role !== 'user') {
            return back()->withErrors(['nim' => 'Akun admin tidak dapat diubah melalui daftar DPT.']);
        }

        $validated = $request->validate([
            'nim' => ['required', 'string', 'max:50', 'unique:users,nim,'.$user->id],
            'name' => ['required', 'string', 'max:255'],
            'kelas' => ['required', 'string', 'max:50'],
            'jurusan' => ['required', 'string', Rule::in(User::JURUSAN_OPTIONS)],
        ], [
            'nim.required' => 'NIM wajib diisi.',
            'nim.unique' => 'NIM tersebut sudah digunakan pemilih lain.',
            'name.required' => 'Nama mahasiswa wajib diisi.',
            'kelas.required' => 'Kelas wajib diisi.',
            'jurusan.required' => 'Jurusan wajib dipilih.',
            'jurusan.in' => 'Jurusan harus Teknik Informatika atau Sistem Informasi.',
        ]);

        $user->update([
            'nim' => trim($validated['nim']),
            'name' => trim($validated['name']),
            'kelas' => strtoupper(trim($validated['kelas'])),
            'jurusan' => $validated['jurusan'],
        ]);

        AuditLog::record(
            $request->user(),
            'voter.updated',
            "Memperbarui data pemilih {$user->name} ({$user->nim} • {$user->kelas} / {$user->jurusan}).",
            $user
        );

        return redirect()->route('admin.dashboard', ['tab' => 'dpt'])
            ->with('success', "Data pemilih {$user->name} ({$user->nim}) berhasil diperbarui.");
    }

    // Hapus Pemilih dari DPT
    public function destroy(Request $request, User $user)
    {
        if ($user->role !== 'user') {
            return back()->withErrors(['nim' => 'Akun admin tidak dapat dihapus.']);
        }

        if ($user->has_voted) {
            return redirect()->route('admin.dashboard', ['tab' => 'dpt'])
                ->withErrors(['nim' => "Pemilih {$user->name} ({$user->nim}) sudah memberikan suara. Reset vote terlebih dahulu sebelum menghapus."]);
        }

        $label = "{$user->name} ({$user->nim})";
        $user->delete();

        AuditLog::record(
            $request->user(),
            'voter.deleted',
            "Menghapus pemilih {$label} dari DPT."
        );

        return redirect()->route('admin.dashboard', ['tab' => 'dpt'])
            ->with('success', "Pemilih {$label} berhasil dihapus dari DPT.");
    }

    // Reset Status Vote Mahasiswa (Membuka Kembali Akun yang Terkunci)
    public function resetVote(Request $request, User $user)
    {
        if ($user->role !== 'user') {
            return back()->withErrors(['nim' => 'Akun admin tidak dapat di-reset.']);
        }

        DB::transaction(function () use ($user) {
            Vote::where('user_id', $user->id)->delete();
            $user->update(['has_voted' => false]);
        });

        AuditLog::record(
            $request->user(),
            'voter.vote_reset',
            "Mereset hak suara untuk {$user->name} ({$user->nim}).",
            $user
        );

        return redirect()->route('admin.dashboard', ['tab' => 'dpt'])
            ->with('success', 'Status vote untuk '.$user->name.' ('.$user->nim.') berhasil di-reset.');
    }

    // Reset Password Pemilih (ke input manual atau NIM sebagai default)
    public function resetPassword(Request $request, User $user)
    {
        if ($user->role !== 'user') {
            return back()->withErrors(['nim' => 'Password admin tidak dapat di-reset dari daftar DPT.']);
        }

        $validated = $request->validate([
            'new_password' => ['nullable', 'string', 'min:6'],
        ], [
            'new_password.min' => 'Password baru minimal 6 karakter.',
        ]);

        $newPassword = filled($validated['new_password'] ?? null)
            ? $validated['new_password']
            : $user->nim;

        $user->update([
            'password' => Hash::make($newPassword),
        ]);

        AuditLog::record(
            $request->user(),
            'voter.password_reset',
            "Mereset password akun pemilih {$user->name} ({$user->nim}).",
            $user
        );

        return redirect()->route('admin.dashboard', ['tab' => 'dpt'])
            ->with('success', "Password untuk {$user->name} ({$user->nim}) berhasil di-reset.");
    }

    // Import Pemilih Massal dari File CSV (format: nim,nama,kelas,jurusan,password)
    public function import(Request $request)
    {
        $request->validate([
            'csv_file' => ['required', 'file', 'mimes:csv,txt', 'max:2048'],
            'default_kelas' => ['nullable', 'string', 'max:50'],
        ], [
            'csv_file.required' => 'Pilih file CSV terlebih dahulu.',
            'csv_file.mimes' => 'Format file harus berupa CSV (.csv atau .txt).',
            'csv_file.max' => 'Ukuran file CSV maksimal 2 MB.',
        ]);

        $rawDefaultKelas = trim((string) $request->input('default_kelas', ''));
        $defaultKelas = $rawDefaultKelas !== '' ? strtoupper($rawDefaultKelas) : null;

        $path = $request->file('csv_file')->getRealPath();
        $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        if (! $lines || count($lines) === 0) {
            return redirect()->route('admin.dashboard', ['tab' => 'dpt'])
                ->withErrors(['csv_file' => 'File CSV kosong atau tidak dapat dibaca.']);
        }

        $firstLine = preg_replace('/^\xEF\xBB\xBF/', '', $lines[0]);
        $delimiter = str_contains($firstLine, ';') && ! str_contains($firstLine, ',') ? ';' : ',';

        $existingNims = User::pluck('nim')->map(fn ($n) => mb_strtolower((string) $n))->flip()->all();
        $rowsToInsert = [];
        $skipped = 0;
        $now = now();
        $isSiakadFormat = false;

        foreach ($lines as $index => $line) {
            $cleanLine = $index === 0 ? preg_replace('/^\xEF\xBB\xBF/', '', $line) : $line;
            $columns = str_getcsv($cleanLine, $delimiter);

            $col0 = trim((string) ($columns[0] ?? ''));
            $col1 = trim((string) ($columns[1] ?? ''));

            if ($index === 0) {
                $col0Lower = rtrim(mb_strtolower($col0), '.');
                $col1Lower = mb_strtolower($col1);

                if ($col0Lower === 'no' && $col1Lower === 'nim') {
                    $isSiakadFormat = true;

                    continue;
                }

                if ($col0Lower === 'nim') {
                    continue;
                }
            }

            if ($isSiakadFormat) {
                $nim = ltrim(trim((string) ($columns[1] ?? '')), "' \t");
                $name = trim((string) ($columns[2] ?? ''));
                $kelas = $defaultKelas;
                $jurusan = User::normalizeJurusan($columns[3] ?? null);
                $password = '';
            } else {
                $nim = ltrim($col0, "' \t");
                $name = $col1;
                $kelas = $defaultKelas;
                $jurusan = null;
                $password = '';

                if (count($columns) >= 4) {
                    $rawKelas = trim((string) ($columns[2] ?? ''));
                    $kelas = $rawKelas !== '' ? strtoupper($rawKelas) : $defaultKelas;
                    $jurusan = User::normalizeJurusan($columns[3] ?? null);
                    $password = trim((string) ($columns[4] ?? ''));
                } else {
                    $password = trim((string) ($columns[2] ?? ''));
                }
            }

            if ($nim === '' || $name === '') {
                $skipped++;

                continue;
            }

            $nimKey = mb_strtolower($nim);
            if (isset($existingNims[$nimKey])) {
                $skipped++;

                continue;
            }

            $existingNims[$nimKey] = true;
            $plainPassword = $password !== '' ? $password : $nim;

            $rowsToInsert[] = [
                'nim' => $nim,
                'name' => $name,
                'kelas' => $kelas,
                'jurusan' => $jurusan,
                'password' => Hash::make($plainPassword),
                'role' => 'user',
                'has_voted' => false,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }

        $importedCount = count($rowsToInsert);
        if ($importedCount > 0) {
            DB::transaction(function () use ($rowsToInsert) {
                foreach (array_chunk($rowsToInsert, 200) as $chunk) {
                    User::insert($chunk);
                }
            });
        }

        AuditLog::record(
            $request->user(),
            'voter.imported',
            "Mengimpor {$importedCount} pemilih dari CSV ({$skipped} baris dilewati)."
        );

        return redirect()->route('admin.dashboard', ['tab' => 'dpt'])
            ->with('success', "Import DPT selesai: {$importedCount} pemilih ditambahkan, {$skipped} baris dilewati (kosong/duplikat).");
    }

    // Download Template CSV DPT (berisi seluruh data mahasiswa terdaftar, atau contoh jika masih kosong)
    public function downloadTemplate()
    {
        $students = User::where('role', 'user')->orderBy('nim', 'asc')->get();

        return response()->streamDownload(function () use ($students) {
            $handle = fopen('php://output', 'w');
            fwrite($handle, "\xEF\xBB\xBF");
            fputcsv($handle, ['nim', 'nama', 'kelas', 'jurusan', 'password']);

            if ($students->isEmpty()) {
                fputcsv($handle, ['2024002', 'Siti Aminah', 'TI-1A', 'Teknik Informatika', 'rahasia123']);
                fputcsv($handle, ['2024003', 'Andi Pratama', 'SI-2B', 'Sistem Informasi', '']);
            } else {
                foreach ($students as $student) {
                    fputcsv($handle, [
                        $student->nim,
                        $student->name,
                        $student->kelas ?? '',
                        $student->jurusan ?? '',
                        '',
                    ]);
                }
            }

            fclose($handle);
        }, 'data-mahasiswa-dpt-evoting.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
