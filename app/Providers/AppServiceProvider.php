<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useTailwind();

        // RateLimiter: Login maksimal 5 kali per menit
        RateLimiter::for('login', function (Request $request) {
            return Limit::perMinute(5)->by($request->ip() . '|' . strtolower((string) $request->input('email')));
        });

        // RateLimiter: Pembuatan pesanan baru maksimal 3 kali per menit
        RateLimiter::for('buat-pesanan', function (Request $request) {
            $key = $request->user()?->id_pengguna ?? $request->ip();

            return Limit::perMinute(3)->by('order|' . $key);
        });

        RateLimiter::for('register', function (Request $request) {
            return Limit::perMinutes(5, 3)->by('register|' . $request->ip());
        });

        RateLimiter::for('poll-pesanan', function (Request $request) {
            return Limit::perMinute(30)->by('poll-pesanan|' . ($request->user()?->id_pengguna ?? $request->ip()));
        });
    }
}
