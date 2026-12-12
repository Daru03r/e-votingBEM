<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureHasNotVoted
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        if ($user && $user->role === 'user' && $user->has_voted) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors(['nim' => 'Akun Anda sudah digunakan untuk memilih dan terkunci selaman pemilihan ini berlangsung.']);
        }

        return $next($request);
    }
}
