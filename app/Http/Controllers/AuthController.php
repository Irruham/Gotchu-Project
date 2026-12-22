<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use App\Support\GotchuHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showLogin(Request $request)
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }

        $activeRole = in_array($request->query('role'), ['pengguna', 'penyedia_jasa', 'admin'], true)
            ? $request->query('role')
            : 'pengguna';

        return view('auth.gateway', ['mode' => 'login', 'activeRole' => $activeRole]);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (!Auth::attempt([
            'email' => strtolower(trim($credentials['email'])),
            'password' => $credentials['password'],
        ])) {
            return back()->withErrors([
                'email' => 'Email atau password tidak sesuai.',
            ])->onlyInput('email');
        }

        $request->session()->regenerate();
        $user = Auth::user();

        if ($user->isDiblokirAtauSuspend()) {
            return redirect()->route('akun.nonaktif');
        }

        return $this->redirectByRole($user)
            ->with('success', 'Selamat datang kembali, ' . $user->nama_lengkap . '!');
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }

        return view('auth.gateway', ['mode' => 'register', 'activeRole' => 'pengguna']);
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', 'unique:pengguna,email'],
            'no_hp' => ['required', 'string', 'max:20'],
            'alamat' => ['required', 'string', 'max:1000'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'foto_verifikasi' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $file = $request->file('foto_verifikasi');
        $filename = Str::uuid() . '.' . $file->extension();
        $path = $file->storeAs('verifikasi', $filename, 'local');

        // Registrasi mandiri khusus role pengguna
        $user = Pengguna::create([
            'nama_lengkap' => $validated['nama_lengkap'],
            'email' => strtolower(trim($validated['email'])),
            'no_hp' => $validated['no_hp'],
            'alamat' => $validated['alamat'],
            'password' => Hash::make($validated['password']),
            'role' => 'pengguna',
            'foto_verifikasi' => $path,
            'status_verifikasi' => 'menunggu',
            'status_akun' => 'aktif',
            'data_terkunci' => false,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('pengguna.beranda')
            ->with('success', 'Registrasi berhasil! Akun Anda sedang menunggu verifikasi Admin sebelum dapat memesan jasa.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah keluar dari akun.');
    }

    public function akunNonaktif()
    {
        $user = Auth::user();
        $waLink = GotchuHelper::csWaLink(
            'Halo CS Gotchu, saya ingin mengajukan banding/tanya status akun: ' . ($user?->email ?? '')
        );

        return view('auth.akun-nonaktif', compact('user', 'waLink'));
    }

    private function redirectByRole(Pengguna $user)
    {
        return match ($user->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'penyedia_jasa' => redirect()->route('mitra.dashboard'),
            default => redirect()->route('pengguna.beranda'),
        };
    }
}
