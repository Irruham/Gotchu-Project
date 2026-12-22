<?php

namespace App\Http\Controllers;

use App\Models\Jasa;
use App\Models\Pengguna;
use App\Models\Pesanan;
use App\Support\GotchuHelper;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $daftarJasa = Jasa::katalogCached();
        $totalSelesai = Pesanan::where('status_pesanan', 'selesai')->count();
        $totalMitra = Pengguna::where('role', 'penyedia_jasa')->where('status_akun', 'aktif')->count();
        $isBuka = GotchuHelper::isJamOperasional();

        return view('home', compact('daftarJasa', 'totalSelesai', 'totalMitra', 'isBuka'));
    }

    public function katalog(Request $request)
    {
        $daftarJasa = Jasa::katalogCached();

        if ($request->filled('q')) {
            $q = strtolower(trim((string) $request->input('q')));
            $daftarJasa = $daftarJasa->filter(function (Jasa $item) use ($q) {
                return str_contains(strtolower($item->nama_jasa), $q)
                    || str_contains(strtolower($item->tipe_jasa), $q)
                    || str_contains(strtolower($item->deskripsi), $q);
            })->values();
        }

        $isBuka = GotchuHelper::isJamOperasional();

        return view('katalog', compact('daftarJasa', 'isBuka'));
    }
}
