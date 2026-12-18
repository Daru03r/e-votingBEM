<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\ElectionSetting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLogin()
    {
        $electionSetting = ElectionSetting::current();
        $votingStatus = $electionSetting->votingStatus();

        return view('auth.login', compact('electionSetting', 'votingStatus'));
    }

    // Memproses login (mendukung NIM atau Nama lengkap terdaftar)
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'nim' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'nim.required' => 'NIM atau Nama wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $loginInput = trim($credentials['nim']);
        $electionSetting = ElectionSetting::current();

        $user = User::where('nim', $loginInput)->first()
            ?? User::whereRaw('LOWER(name) = ?', [mb_strtolower($loginInput)])->first();

        if ($user) {
            // Login khusus Pemilihan Ketua MPM menggunakan token MPM yang diatur oleh Admin
            $mpmToken = trim((string) ($electionSetting->mpm_token ?? ''));
            if ($user->role === 'user' && $mpmToken !== '' && hash_equals($mpmToken, $credentials['password'])) {
                if ($user->has_voted_mpm) {
                    return back()->withErrors([
                        'nim' => 'Akun ini sudah menggunakan hak suaranya untuk Pemilihan Ketua MPM dan terkunci permanen.',
                    ])->onlyInput('nim');
                }

                Auth::login($user);
                $request->session()->regenerate();
                $request->session()->put('voting_type', 'mpm');

                return redirect()->intended('/dashboard');
            }

            if (Hash::check($credentials['password'], $user->password)) {
                // Cek jika mahasiswa sudah pernah memilih BEM -> langsung tolak
                if ($user->role === 'user' && $user->has_voted) {
                    return back()->withErrors([
                        'nim' => 'Akun ini sudah menggunakan hak suaranya untuk Pemilihan BEM dan terkunci permanen.',
                    ])->onlyInput('nim');
                }

                Auth::login($user);
                $request->session()->regenerate();
                $request->session()->put('voting_type', 'bem');

                if ($user->role === 'admin') {
                    return redirect()->intended('/admin/dashboard');
                }

                return redirect()->intended('/dashboard');
            }
        }

        return back()->withErrors([
            'nim' => 'NIM/Nama atau password yang Anda masukkan salah.',
        ])->onlyInput('nim');
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    // Halaman ubah password
    public function showChangePassword()
    {
        return view('auth.password');
    }

    // Proses ubah password
    public function updatePassword(Request $request)
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'current_password.required' => 'Password saat ini wajib diisi.',
            'current_password.current_password' => 'Password saat ini tidak sesuai.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password baru minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        $user = $request->user();
        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        if ($user->isAdmin()) {
            AuditLog::record($user, 'password.changed', "Admin {$user->name} ({$user->nim}) memperbarui password akunnya.", $user);
        }

        $redirectRoute = $user->isAdmin() ? 'admin.dashboard' : 'dashboard';

        return redirect()->route($redirectRoute)
            ->with('success', 'Password akun Anda berhasil diperbarui.');
    }
}
