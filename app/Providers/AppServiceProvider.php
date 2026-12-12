<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Carbon::setLocale('id');

        RateLimiter::for('login', function (Request $request) {
            $nim = mb_strtolower(trim((string) $request->input('nim', '')));
            $key = $nim.'|'.$request->ip();

            return Limit::perMinute(5)->by($key)->response(function (Request $request, array $headers) {
                $retryAfter = $headers['Retry-After'] ?? 60;

                return back()
                    ->withErrors([
                        'nim' => "Terlalu banyak percobaan login. Silakan tunggu {$retryAfter} detik sebelum mencoba lagi.",
                    ])
                    ->onlyInput('nim');
            });
        });
    }
}
