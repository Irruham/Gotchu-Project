<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MitraController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\ProtectedMediaController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rute Publik
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/katalog', [HomeController::class, 'katalog'])->name('katalog');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:register');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/akun-nonaktif', [AuthController::class, 'akunNonaktif'])->name('akun.nonaktif');
    Route::get('/media/pengguna/{pengguna}/verifikasi', [ProtectedMediaController::class, 'verification'])->name('media.verifikasi');
    Route::get('/media/pesanan/{pesanan}/pembayaran/{kind}', [ProtectedMediaController::class, 'payment'])->name('media.pembayaran');
    Route::get('/media/bukti-kerja/{bukti}', [ProtectedMediaController::class, 'workProof'])->name('media.bukti-kerja');
});

/*
|--------------------------------------------------------------------------
| Rute Pengguna (role: pengguna)
|--------------------------------------------------------------------------
*/
Route::prefix('pengguna')->name('pengguna.')->middleware(['auth', 'checkRole:pengguna'])->group(function () {
    Route::get('/beranda', [PenggunaController::class, 'beranda'])->name('beranda');
    Route::get('/profil', [PenggunaController::class, 'profil'])->name('profil');
    Route::put('/profil', [PenggunaController::class, 'updateProfil'])->name('profil.update');

    Route::get('/pesanan/buat', [PenggunaController::class, 'createPesanan'])->name('pesanan.create');
    Route::post('/pesanan', [PenggunaController::class, 'storePesanan'])
        ->middleware('throttle:buat-pesanan')
        ->name('pesanan.store');
    Route::get('/pesanan', [PenggunaController::class, 'riwayat'])->name('pesanan.index');
    Route::get('/pesanan/{kode}', [PenggunaController::class, 'detailPesanan'])->name('pesanan.show');
    Route::get('/pesanan/{kode}/poll', [PenggunaController::class, 'pollStatus'])->name('pesanan.poll');
    Route::post('/pesanan/{kode}/bukti-qris', [PenggunaController::class, 'uploadBuktiQris'])->name('pesanan.bukti-qris');
    Route::post('/pesanan/{kode}/batal', [PenggunaController::class, 'batalPesanan'])->name('pesanan.batal');
    Route::post('/pesanan/{kode}/ulasan', [PenggunaController::class, 'storeUlasan'])->name('pesanan.ulasan');
});

/*
|--------------------------------------------------------------------------
| Rute Penyedia Jasa / Mitra (prefix: mitra/*, role: penyedia_jasa)
|--------------------------------------------------------------------------
*/
Route::prefix('mitra')->name('mitra.')->middleware(['auth', 'checkRole:penyedia_jasa'])->group(function () {
    Route::get('/dashboard', [MitraController::class, 'dashboard'])->name('dashboard');
    Route::get('/pesanan-masuk', [MitraController::class, 'pesananMasuk'])->name('pesanan-masuk');
    Route::get('/pesanan-masuk/poll', [MitraController::class, 'pollPesananMasuk'])->middleware('throttle:poll-pesanan')->name('pesanan-masuk.poll');
    Route::post('/pesanan/{kode}/terima', [MitraController::class, 'terimaPesanan'])->name('pesanan.terima');
    Route::post('/pesanan/{kode}/tolak', [MitraController::class, 'tolakPesanan'])->name('pesanan.tolak');

    Route::get('/tugas-aktif', [MitraController::class, 'tugasAktif'])->name('tugas-aktif');
    Route::post('/pesanan/{kode}/bukti-kerja', [MitraController::class, 'uploadBuktiKerja'])->name('pesanan.bukti-kerja');
    Route::post('/pesanan/{kode}/bukti-tunai', [MitraController::class, 'uploadBuktiTunai'])->name('pesanan.bukti-tunai');
    Route::post('/pesanan/{kode}/selesai', [MitraController::class, 'selesaikanPesanan'])->name('pesanan.selesai');

    Route::get('/riwayat', [MitraController::class, 'riwayat'])->name('riwayat');
    Route::get('/pendapatan', [MitraController::class, 'pendapatan'])->name('pendapatan');
    Route::get('/profil', [MitraController::class, 'profil'])->name('profil');
    Route::post('/profil/ajukan', [MitraController::class, 'ajukanUbahProfil'])->name('profil.ajukan');
});

/*
|--------------------------------------------------------------------------
| Rute Admin (prefix: admin/*, role: admin)
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->middleware(['auth', 'checkRole:admin'])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/dashboard/poll', [AdminController::class, 'pollDashboard'])->name('dashboard.poll');

    Route::get('/jasa', [AdminController::class, 'jasaIndex'])->name('jasa.index');
    Route::post('/jasa', [AdminController::class, 'jasaStore'])->name('jasa.store');
    Route::put('/jasa/{jasa}', [AdminController::class, 'jasaUpdate'])->name('jasa.update');
    Route::delete('/jasa/{jasa}', [AdminController::class, 'jasaDestroy'])->name('jasa.destroy');

    Route::get('/pengguna', [AdminController::class, 'penggunaIndex'])->name('pengguna.index');
    Route::post('/pengguna/penyedia', [AdminController::class, 'storePenyedia'])->name('pengguna.penyedia.store');
    Route::post('/pengguna/{pengguna}/verifikasi', [AdminController::class, 'verifikasiAkun'])->name('pengguna.verifikasi');
    Route::post('/pengguna/{pengguna}/status', [AdminController::class, 'updateStatusAkun'])->name('pengguna.status');
    Route::post('/pengguna/pengajuan-profil/{id}/approve', [AdminController::class, 'approveProfil'])->name('pengajuan-profil.approve');
    Route::post('/pengguna/pengajuan-profil/{id}/reject', [AdminController::class, 'rejectProfil'])->name('pengajuan-profil.reject');

    Route::get('/pesanan', [AdminController::class, 'pesananIndex'])->name('pesanan.index');
    Route::get('/pesanan/{kode}', [AdminController::class, 'pesananDetail'])->name('pesanan.show');
    Route::post('/pesanan/{kode}/verifikasi-bayar', [AdminController::class, 'verifikasiBayar'])->name('pesanan.verifikasi-bayar');
    Route::post('/bukti-kerja/{bukti}/verifikasi', [AdminController::class, 'verifikasiBuktiKerja'])->name('bukti-kerja.verifikasi');

    Route::get('/ulasan', [AdminController::class, 'ulasanIndex'])->name('ulasan.index');
});
