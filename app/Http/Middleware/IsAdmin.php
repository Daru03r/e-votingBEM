<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IsAdmin
{
    public function handle(Request $request, Closure $next)
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        if (Auth::user()->role !== 'admin') {
            return redirect()->route('dashboard')
                ->withErrors(['nim' => 'Akses ditolak. Halaman ini khusus untuk Admin.']);
        }

        return $next($request);
    }
}
