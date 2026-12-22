<?php

namespace App\Http\Controllers;

use App\Models\Jasa;
use App\Models\Pesanan;
use App\Models\Ulasan;
use App\Support\GotchuHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class PenggunaController extends Controller
{
    public function beranda(Request $request)
    {
        $user = Auth::user();
        $daftarJasa = Jasa::katalogCached();

        if ($request->filled('q')) {
            $q = strtolower(trim((string) $request->input('q')));
            $daftarJasa = $daftarJasa->filter(fn (Jasa $j) => str_contains(strtolower($j->nama_jasa), $q)
                || str_contains(strtolower($j->tipe_jasa), $q)
                || str_contains(strtolower($j->deskripsi), $q))->values();
        }

        $pesananAktif = Pesanan::with(['jasa', 'penyedia'])
            ->where('id_pengguna', $user->id_pengguna)
            ->whereIn('status_pesanan', ['menunggu_bayar', 'menunggu_konfirmasi', 'diproses'])
            ->orderByDesc('created_at')
            ->get();

        $isBuka = GotchuHelper::isJamOperasional();

        return view('pengguna.beranda', compact('user', 'daftarJasa', 'pesananAktif', 'isBuka'));
    }

    public function profil()
    {
        $user = Auth::user();

        return view('pengguna.profil', compact('user'));
    }

    public function updateProfil(Request $request)
    {
        $user = Auth::user();

        if ($user->data_terkunci) {
            return back()->with('error', 'Data profil Anda sedang dikunci oleh Admin. Hubungi CS WhatsApp jika perlu perubahan.');
        }

        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'no_hp' => ['required', 'string', 'max:20'],
            'alamat' => ['nullable', 'string', 'max:1000'],
            'password' => ['nullable', 'confirmed', Password::min(8)],
        ]);

        $payload = [
            'nama_lengkap' => $validated['nama_lengkap'],
            'no_hp' => $validated['no_hp'],
            'alamat' => $validated['alamat'] ?? null,
        ];

        if (!empty($validated['password'])) {
            $payload['password'] = Hash::make($validated['password']);
        }

        // Pengguna tidak dapat mengubah role, status_akun, atau status_verifikasi
        $user->update($payload);

        return back()->with('success', 'Profil Anda berhasil diperbarui.');
    }

    public function createPesanan(Request $request)
    {
        $user = Auth::user();
        $isBuka = GotchuHelper::isJamOperasional();
        $daftarJasa = Jasa::katalogCached();
        $selectedId = $request->query('id_jasa');

        return view('pengguna.pesanan.create', compact('user', 'isBuka', 'daftarJasa', 'selectedId'));
    }

    public function storePesanan(Request $request)
    {
        $user = Auth::user();

        if (!GotchuHelper::isJamOperasional()) {
            return back()->with('error', 'Pemesanan hanya dibuka pada jam operasional ' . GotchuHelper::jamOperasionalLabel() . '.');
        }

        if (!$user->isTerverifikasi()) {
            return back()->with('error', 'Akun Anda belum terverifikasi oleh Admin. Silakan tunggu verifikasi atau hubungi CS WhatsApp.');
        }

        $validated = $request->validate([
            'id_jasa' => ['required', 'exists:jasa,id_jasa'],
            'judul_tugas' => ['required', 'string', 'max:150'],
            'deskripsi_tugas' => ['required', 'string', 'max:1500'],
            'lokasi' => ['required', 'string', 'max:500'],
            'jadwal_tipe' => ['required', 'in:sekarang,terjadwal'],
            'jadwal_pesanan' => ['required_if:jadwal_tipe,terjadwal', 'nullable', 'date'],
            'catatan_tambahan' => ['nullable', 'string', 'max:500'],
            'metode_bayar' => ['required', 'in:qris,tunai'],
            'bukti_bayar_pengguna' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $jasa = Jasa::findOrFail($validated['id_jasa']);

        $jadwalPesanan = $validated['jadwal_tipe'] === 'terjadwal'
            ? $validated['jadwal_pesanan']
            : GotchuHelper::nowWib()->toDateTimeString();

        $catatanGabungan = implode("\n", array_filter([
            'Judul Tugas: ' . trim($validated['judul_tugas']),
            'Deskripsi: ' . trim($validated['deskripsi_tugas']),
            'Lokasi: ' . trim($validated['lokasi']),
            'Jadwal: ' . ($validated['jadwal_tipe'] === 'sekarang' ? 'Sekarang Juga' : 'Terjadwal'),
            !empty($validated['catatan_tambahan']) ? 'Catatan Mitra: ' . trim($validated['catatan_tambahan']) : null,
        ]));

        $buktiPath = null;
        if ($validated['metode_bayar'] === 'qris' && $request->hasFile('bukti_bayar_pengguna')) {
            $file = $request->file('bukti_bayar_pengguna');
            $buktiPath = $file->storeAs('bukti_bayar', Str::uuid() . '.' . $file->extension(), 'local');
        }

        // Status pesanan berbeda sesuai metode bayar
        $statusAwal = $validated['metode_bayar'] === 'qris'
            ? 'menunggu_bayar'
            : 'menunggu_konfirmasi';

        $pesanan = Pesanan::create([
            'kode_pesanan' => 'GTC-' . now()->format('Ymd') . '-' . strtoupper(Str::random(5)),
            'id_pengguna' => $user->id_pengguna,
            'id_penyedia' => null,
            'id_jasa' => $jasa->id_jasa,
            'catatan_pesanan' => $catatanGabungan,
            'jadwal_pesanan' => $jadwalPesanan,
            'estimasi_biaya' => $jasa->harga_dasar, // Tarif flat disalin dari jasa.harga_dasar
            'metode_bayar' => $validated['metode_bayar'],
            'bukti_bayar_pengguna' => $buktiPath,
            'status_bayar' => 'menunggu',
            'status_pesanan' => $statusAwal,
        ]);

        $pesan = $validated['metode_bayar'] === 'qris'
            ? 'Pesanan dibuat! Silakan unggah bukti bayar QRIS (jika belum) agar Admin memverifikasi sebelum masuk ke bursa mitra.'
            : 'Pesanan Tunai dibuat dan langsung dikirim ke bursa pesanan penyedia jasa!';

        return redirect()->route('pengguna.pesanan.show', $pesanan->kode_pesanan)->with('success', $pesan);
    }

    public function riwayat()
    {
        $pesanan = Pesanan::with(['jasa', 'penyedia', 'ulasan'])
            ->where('id_pengguna', Auth::id())
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('pengguna.pesanan.index', compact('pesanan'));
    }

    public function detailPesanan(string $kode)
    {
        $pesanan = Pesanan::with(['jasa', 'penyedia', 'buktiPengerjaan', 'ulasan'])
            ->where('kode_pesanan', $kode)
            ->where('id_pengguna', Auth::id())
            ->firstOrFail();

        $waMitra = $pesanan->penyedia
            ? GotchuHelper::waLink($pesanan->penyedia->no_hp, "Halo, saya pemesan Gotchu ({$pesanan->kode_pesanan}).")
            : null;
        $waCs = GotchuHelper::csWaLink("Halo CS Gotchu, saya butuh bantuan terkait pesanan {$pesanan->kode_pesanan}.");

        return view('pengguna.pesanan.show', compact('pesanan', 'waMitra', 'waCs'));
    }

    public function uploadBuktiQris(Request $request, string $kode)
    {
        $pesanan = Pesanan::where('kode_pesanan', $kode)
            ->where('id_pengguna', Auth::id())
            ->where('metode_bayar', 'qris')
            ->firstOrFail();

        if (!in_array($pesanan->status_pesanan, ['menunggu_bayar'], true) && $pesanan->status_bayar !== 'ditolak') {
            return back()->with('error', 'Bukti QRIS tidak dapat diubah pada status pesanan saat ini.');
        }

        $request->validate([
            'bukti_bayar_pengguna' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $file = $request->file('bukti_bayar_pengguna');
        $path = $file->storeAs('bukti_bayar', Str::uuid() . '.' . $file->extension(), 'local');

        $pesanan->update([
            'bukti_bayar_pengguna' => $path,
            'status_bayar' => 'menunggu',
        ]);

        return back()->with('success', 'Bukti bayar QRIS berhasil diunggah. Menunggu verifikasi Admin.');
    }

    public function batalPesanan(string $kode)
    {
        $pesanan = Pesanan::where('kode_pesanan', $kode)
            ->where('id_pengguna', Auth::id())
            ->firstOrFail();

        if (!$pesanan->bolehDibatalkanPengguna()) {
            return back()->with('error', 'Pesanan tidak dapat dibatalkan karena sudah diterima penyedia jasa atau sudah selesai.');
        }

        $pesanan->update(['status_pesanan' => 'dibatalkan']);

        return back()->with('success', 'Pesanan berhasil dibatalkan.');
    }

    public function storeUlasan(Request $request, string $kode)
    {
        $pesanan = Pesanan::where('kode_pesanan', $kode)
            ->where('id_pengguna', Auth::id())
            ->where('status_pesanan', 'selesai')
            ->firstOrFail();

        if ($pesanan->ulasan()->exists()) {
            return back()->with('error', 'Anda sudah memberikan ulasan untuk pesanan ini.');
        }

        if (!$pesanan->id_penyedia) {
            return back()->with('error', 'Penyedia jasa belum tercatat pada pesanan ini.');
        }

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'ulasan' => ['nullable', 'string', 'max:1000'],
        ]);

        Ulasan::create([
            'id_pesanan' => $pesanan->id_pesanan,
            'id_pengguna' => Auth::id(),
            'id_penyedia' => $pesanan->id_penyedia,
            'rating' => $validated['rating'],
            'ulasan' => $validated['ulasan'] ?? null,
        ]);

        return back()->with('success', 'Terima kasih! Rating dan ulasan Anda telah tersimpan.');
    }

    public function pollStatus(string $kode)
    {
        $pesanan = Pesanan::with(['penyedia:id_pengguna,nama_lengkap,no_hp', 'buktiPengerjaan'])
            ->where('kode_pesanan', $kode)
            ->where('id_pengguna', Auth::id())
            ->firstOrFail();

        return response()->json([
            'kode_pesanan' => $pesanan->kode_pesanan,
            'status_pesanan' => $pesanan->status_pesanan,
            'status_bayar' => $pesanan->status_bayar,
            'penyedia' => $pesanan->penyedia?->nama_lengkap,
            'jumlah_bukti' => $pesanan->buktiPengerjaan->count(),
            'bukti_disetujui' => $pesanan->buktiPengerjaan->where('status_verifikasi_admin', 'disetujui')->count(),
            'updated_at' => optional($pesanan->updated_at)->toIso8601String(),
        ]);
    }
}
