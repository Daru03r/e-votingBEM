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
        $votingType = $request->session()->get('voting_type', 'bem');

        if ($user && $user->role === 'user' && $user->hasVotedFor($votingType)) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            $label = $votingType === 'mpm' ? 'Pemilihan Ketua MPM' : 'Pemilihan BEM';

            return redirect()->route('login')
                ->withErrors(['nim' => "Akun Anda sudah digunakan untuk {$label} dan terkunci selamanya."]);
        }

        return $next($request);
    }
}
