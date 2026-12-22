<?php

namespace App\Http\Controllers;

use App\Models\Pesanan;
use App\Models\BuktiPengerjaan;
use App\Models\Ulasan;
use App\Support\GotchuHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class MitraController extends Controller
{
    public function dashboard()
    {
        $user = Auth::user();
        $isBuka = GotchuHelper::isJamOperasional();
        $hiddenIds = GotchuHelper::hiddenOrderIds($user->id_pengguna);

        $pesananMasukCount = Pesanan::where('status_pesanan', 'menunggu_konfirmasi')
            ->whereNull('id_penyedia')
            ->when(!empty($hiddenIds), fn ($q) => $q->whereNotIn('id_pesanan', $hiddenIds))
            ->count();

        $tugasAktif = Pesanan::with(['jasa', 'pengguna', 'buktiPengerjaan'])
            ->where('id_penyedia', $user->id_pengguna)
            ->where('status_pesanan', 'diproses')
            ->orderByDesc('updated_at')
            ->get();

        $totalPendapatan = Pesanan::where('id_penyedia', $user->id_pengguna)
            ->where('status_pesanan', 'selesai')
            ->sum('estimasi_biaya');

        $totalSelesai = Pesanan::where('id_penyedia', $user->id_pengguna)
            ->where('status_pesanan', 'selesai')
            ->count();

        $ratingAvg = Ulasan::where('id_penyedia', $user->id_pengguna)->avg('rating');

        return view('mitra.dashboard', compact(
            'user',
            'isBuka',
            'pesananMasukCount',
            'tugasAktif',
            'totalPendapatan',
            'totalSelesai',
            'ratingAvg'
        ));
    }

    public function pesananMasuk()
    {
        $user = Auth::user();
        $isBuka = GotchuHelper::isJamOperasional();
        $hiddenIds = GotchuHelper::hiddenOrderIds($user->id_pengguna);

        $orders = Pesanan::with(['jasa', 'pengguna'])
            ->where('status_pesanan', 'menunggu_konfirmasi')
            ->whereNull('id_penyedia')
            ->when(!empty($hiddenIds), fn ($q) => $q->whereNotIn('id_pesanan', $hiddenIds))
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('mitra.pesanan-masuk', compact('orders', 'isBuka'));
    }

    public function pollPesananMasuk()
    {
        $user = Auth::user();
        $hiddenIds = GotchuHelper::hiddenOrderIds($user->id_pengguna);

        $orders = Pesanan::with(['jasa:id_jasa,nama_jasa', 'pengguna:id_pengguna,nama_lengkap'])
            ->where('status_pesanan', 'menunggu_konfirmasi')
            ->whereNull('id_penyedia')
            ->when(!empty($hiddenIds), fn ($q) => $q->whereNotIn('id_pesanan', $hiddenIds))
            ->orderByDesc('created_at')
            ->limit(50)
            ->get()
            ->map(fn (Pesanan $p) => [
                'kode_pesanan' => $p->kode_pesanan,
                'jasa' => $p->jasa?->nama_jasa,
                'pengguna' => $p->pengguna?->nama_lengkap,
                'estimasi_biaya' => (float) $p->estimasi_biaya,
                'metode_bayar' => $p->metode_bayar,
                'jadwal_pesanan' => optional($p->jadwal_pesanan)->format('d M Y H:i'),
                'catatan_pesanan' => $p->catatan_pesanan,
            ]);

        return response()->json([
            'count' => $orders->count(),
            'is_buka' => GotchuHelper::isJamOperasional(),
            'orders' => $orders,
        ]);
    }

    public function terimaPesanan(string $kode)
    {
        if (!GotchuHelper::isJamOperasional()) {
            return back()->with('error', 'Penerimaan pesanan terkunci di luar jam operasional (' . GotchuHelper::jamOperasionalLabel() . ').');
        }

        $mitraId = Auth::id();

        try {
            DB::transaction(function () use ($kode, $mitraId) {
                $pesanan = Pesanan::where('kode_pesanan', $kode)->lockForUpdate()->firstOrFail();

                if ($pesanan->status_pesanan !== 'menunggu_konfirmasi' || $pesanan->id_penyedia !== null) {
                    throw new \RuntimeException('Maaf, pesanan ini sudah diambil mitra lain atau tidak lagi tersedia.');
                }

                $pesanan->update([
                    'id_penyedia' => $mitraId,
                    'status_pesanan' => 'diproses',
                ]);
            });

            return redirect()->route('mitra.tugas-aktif')
                ->with('success', 'Pesanan berhasil Anda ambil! Segera hubungi pengguna via WhatsApp dan kerjakan sesuai instruksi.');
        } catch (\RuntimeException $e) {
            return redirect()->route('mitra.pesanan-masuk')->with('error', $e->getMessage());
        }
    }

    public function tolakPesanan(string $kode)
    {
        $pesanan = Pesanan::where('kode_pesanan', $kode)
            ->where('status_pesanan', 'menunggu_konfirmasi')
            ->whereNull('id_penyedia')
            ->firstOrFail();

        // Hanya disembunyikan di panel penyedia jasa ini agar tidak mengganggu (tetap tampil untuk mitra lain)
        GotchuHelper::hideOrderForProvider(Auth::id(), $pesanan->id_pesanan);

        return back()->with('success', "Pesanan {$pesanan->kode_pesanan} telah disembunyikan dari daftar pesanan masuk Anda.");
    }

    public function tugasAktif()
    {
        $orders = Pesanan::with(['jasa', 'pengguna', 'buktiPengerjaan'])
            ->where('id_penyedia', Auth::id())
            ->where('status_pesanan', 'diproses')
            ->orderByDesc('updated_at')
            ->get();

        $isBuka = GotchuHelper::isJamOperasional();

        return view('mitra.tugas-aktif', compact('orders', 'isBuka'));
    }

    public function uploadBuktiKerja(Request $request, string $kode)
    {
        if (!GotchuHelper::isJamOperasional()) {
            return back()->with('error', 'Aktivitas kerja terkunci di luar jam operasional (' . GotchuHelper::jamOperasionalLabel() . ').');
        }

        $pesanan = Pesanan::where('kode_pesanan', $kode)
            ->where('id_penyedia', Auth::id())
            ->where('status_pesanan', 'diproses')
            ->firstOrFail();

        $validated = $request->validate([
            'foto_pengerjaan' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
        ]);

        $file = $request->file('foto_pengerjaan');
        $path = $file->storeAs('bukti_pengerjaan', Str::uuid() . '.' . $file->extension(), 'local');

        BuktiPengerjaan::create([
            'id_pesanan' => $pesanan->id_pesanan,
            'foto_pengerjaan' => $path,
            'keterangan' => $validated['keterangan'] ?? null,
            'status_verifikasi_admin' => 'menunggu',
        ]);

        return back()->with('success', 'Bukti pengerjaan berhasil diunggah. Menunggu persetujuan Admin sebelum pesanan dapat diselesaikan.');
    }

    public function uploadBuktiTunai(Request $request, string $kode)
    {
        $pesanan = Pesanan::where('kode_pesanan', $kode)
            ->where('id_penyedia', Auth::id())
            ->where('metode_bayar', 'tunai')
            ->whereIn('status_pesanan', ['diproses', 'selesai'])
            ->firstOrFail();

        $request->validate([
            'bukti_bayar_penyedia' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $file = $request->file('bukti_bayar_penyedia');
        $path = $file->storeAs('bukti_bayar', Str::uuid() . '.' . $file->extension(), 'local');

        $pesanan->update([
            'bukti_bayar_penyedia' => $path,
            'status_bayar' => 'menunggu',
        ]);

        return back()->with('success', 'Bukti terima tunai berhasil dikirim ke Admin untuk diverifikasi.');
    }

    public function selesaikanPesanan(string $kode)
    {
        $pesanan = Pesanan::where('kode_pesanan', $kode)
            ->where('id_penyedia', Auth::id())
            ->where('status_pesanan', 'diproses')
            ->firstOrFail();

        // Syarat wajib Tahap 3: Bukti pengerjaan harus disetujui Admin dahulu
        if (!$pesanan->hasApprovedBukti()) {
            return back()->with('error', 'Pesanan belum dapat diselesaikan. Bukti pengerjaan harus disetujui Admin terlebih dahulu.');
        }

        $pesanan->update(['status_pesanan' => 'selesai']);

        return redirect()->route('mitra.riwayat')
            ->with('success', "Pesanan {$pesanan->kode_pesanan} selesai! Pendapatan Anda telah diperbarui.");
    }

    public function riwayat()
    {
        $orders = Pesanan::with(['jasa', 'pengguna', 'ulasan'])
            ->where('id_penyedia', Auth::id())
            ->where('status_pesanan', 'selesai')
            ->orderByDesc('updated_at')
            ->paginate(10);

        return view('mitra.riwayat', compact('orders'));
    }

    public function pendapatan()
    {
        $mitraId = Auth::id();
        $now = GotchuHelper::nowWib();

        $total = Pesanan::where('id_penyedia', $mitraId)->where('status_pesanan', 'selesai')->sum('estimasi_biaya');
        $mingguIni = Pesanan::where('id_penyedia', $mitraId)
            ->where('status_pesanan', 'selesai')
            ->whereBetween('updated_at', [$now->copy()->startOfWeek(), $now->copy()->endOfWeek()])
            ->sum('estimasi_biaya');
        $bulanIni = Pesanan::where('id_penyedia', $mitraId)
            ->where('status_pesanan', 'selesai')
            ->whereMonth('updated_at', $now->month)
            ->whereYear('updated_at', $now->year)
            ->sum('estimasi_biaya');

        $rincian = Pesanan::with('jasa')
            ->where('id_penyedia', $mitraId)
            ->where('status_pesanan', 'selesai')
            ->orderByDesc('updated_at')
            ->paginate(10);

        return view('mitra.pendapatan', compact('total', 'mingguIni', 'bulanIni', 'rincian'));
    }

    public function profil()
    {
        $user = Auth::user();
        $pengajuan = GotchuHelper::getProfilRequest($user->id_pengguna);

        return view('mitra.profil', compact('user', 'pengajuan'));
    }

    public function ajukanUbahProfil(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'no_hp' => ['required', 'string', 'max:20'],
            'alamat' => ['nullable', 'string', 'max:1000'],
            'alasan' => ['nullable', 'string', 'max:500'],
        ]);

        // Simpan draf di local storage agar tabel pengguna tidak berubah sebelum di-approve Admin
        GotchuHelper::saveProfilRequest($user->id_pengguna, [
            'id_pengguna' => $user->id_pengguna,
            'email' => $user->email,
            'nama_lama' => $user->nama_lengkap,
            'nama_lengkap' => $validated['nama_lengkap'],
            'no_hp' => $validated['no_hp'],
            'alamat' => $validated['alamat'] ?? null,
            'alasan' => $validated['alasan'] ?? null,
            'diajukan_pada' => GotchuHelper::nowWib()->toDateTimeString(),
        ]);

        return back()->with('success', 'Pengajuan perubahan profil telah dikirim dan menunggu persetujuan Admin.');
    }
}
