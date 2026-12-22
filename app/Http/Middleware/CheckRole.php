<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!Auth::check()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Silakan login terlebih dahulu.'], 401);
            }

            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $user = Auth::user();

        if ($user->isDiblokirAtauSuspend() && !$request->routeIs('akun.nonaktif', 'logout')) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Akun Anda sedang ' . $user->status_akun . '. Silakan hubungi CS WhatsApp.',
                ], 403);
            }

            return redirect()->route('akun.nonaktif');
        }

        if (!empty($roles) && !in_array($user->role, $roles, true)) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Anda tidak memiliki hak akses.'], 403);
            }

            return match ($user->role) {
                'admin' => redirect()->route('admin.dashboard')->with('error', 'Akses halaman dibatasi.'),
                'penyedia_jasa' => redirect()->route('mitra.dashboard')->with('error', 'Akses halaman dibatasi.'),
                default => redirect()->route('pengguna.beranda')->with('error', 'Akses halaman dibatasi.'),
            };
        }

        return $next($request);
    }
}
