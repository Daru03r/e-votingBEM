<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\ElectionSetting;
use App\Models\User;
use App\Models\Vote;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class VotingController extends Controller
{
    // Halaman Dashboard: Profil Kandidat, Visi Misi & Tombol Menuju Halaman Voting
    public function index()
    {
        $candidates = Candidate::orderBy('nomor_urut', 'asc')->get();
        $electionSetting = ElectionSetting::current();
        $votingStatus = $electionSetting->votingStatus();

        return view('user.dashboard', compact('candidates', 'electionSetting', 'votingStatus'));
    }

    // Halaman Khusus Voting: Bisa memilih paslon tertentu (?paslon=ID) atau pilih langsung di halaman ini
    public function voting(Request $request)
    {
        $user = Auth::user();
        $electionSetting = ElectionSetting::current();
        $votingStatus = $electionSetting->votingStatus();

        if ($user->role === 'user' && ! $votingStatus['open']) {
            return redirect()->route('dashboard')
                ->withErrors(['voting' => $votingStatus['reason']]);
        }

        $candidates = Candidate::orderBy('nomor_urut', 'asc')->get();

        if ($candidates->isEmpty()) {
            return redirect()->route('dashboard')
                ->withErrors(['voting' => 'Belum ada pasangan calon yang terdaftar.']);
        }

        $selectedCandidate = null;
        if ($request->filled('paslon')) {
            $selectedCandidate = $candidates->firstWhere('id', (int) $request->query('paslon'));
        }

        return view('user.voting', compact('candidates', 'selectedCandidate', 'electionSetting', 'votingStatus'));
    }

    // Proses Kirim Suara & Kunci Akun Selamanya
    public function store(Request $request)
    {
        $user = Auth::user();

        if ($user->role !== 'user') {
            return redirect()->route('admin.dashboard')
                ->withErrors(['voting' => 'Akun admin tidak diperbolehkan memberikan suara.']);
        }

        $votingStatus = ElectionSetting::current()->votingStatus();
        if (! $votingStatus['open']) {
            return redirect()->route('dashboard')
                ->withErrors(['voting' => $votingStatus['reason']]);
        }

        if ($user->has_voted) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors(['nim' => 'Akun Anda sudah digunakan untuk memilih dan terkunci secara permanen.']);
        }

        $validated = $request->validate([
            'candidate_id' => ['required', 'exists:candidates,id'],
            'agreement' => ['accepted'],
        ], [
            'candidate_id.required' => 'Silakan pilih salah satu pasangan calon terlebih dahulu.',
            'candidate_id.exists' => 'Pasangan calon yang dipilih tidak valid.',
            'agreement.accepted' => 'Centang pernyataan persetujuan terlebih dahulu sebelum mengirim suara.',
        ]);

        $candidate = Candidate::findOrFail($validated['candidate_id']);

        $alreadyVoted = DB::transaction(function () use ($user, $candidate) {
            $lockedUser = User::whereKey($user->id)->lockForUpdate()->firstOrFail();

            if ($lockedUser->has_voted || Vote::where('user_id', $lockedUser->id)->exists()) {
                return true;
            }

            Vote::create([
                'user_id' => $lockedUser->id,
                'candidate_id' => $candidate->id,
            ]);

            $lockedUser->update([
                'has_voted' => true,
            ]);

            return false;
        });

        // Otomatis logout setelah memilih
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($alreadyVoted) {
            return redirect()->route('login')
                ->withErrors(['nim' => 'Akun Anda sudah digunakan untuk memilih dan terkunci secara permanen.']);
        }

        return redirect()->route('vote.success')
            ->with('vote_submitted', true)
            ->with('vote_receipt_time', now()->translatedFormat('d F Y, H:i:s') . ' WIB');
    }

    // Halaman Konfirmasi Setelah Vote (hanya dapat diakses setelah submit suara)
    public function thankyou(Request $request)
    {
        if (! $request->session()->get('vote_submitted')) {
            return redirect()->route('login');
        }

        $electionSetting = ElectionSetting::current();

        return view('user.thankyou', compact('electionSetting'));
    }
}
