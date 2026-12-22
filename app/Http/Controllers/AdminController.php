<?php

namespace App\Http\Controllers;

use App\Models\BuktiPengerjaan;
use App\Models\Jasa;
use App\Models\Pengguna;
use App\Models\Pesanan;
use App\Models\Ulasan;
use App\Support\GotchuHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class AdminController extends Controller
{
    public function dashboard()
    {
        $isBuka = GotchuHelper::isJamOperasional();

        $stats = [
            'total_pengguna' => Pengguna::where('role', 'pengguna')->count(),
            'total_mitra' => Pengguna::where('role', 'penyedia_jasa')->count(),
            'akun_menunggu' => Pengguna::where('role', 'pengguna')->where('status_verifikasi', 'menunggu')->count(),
            'pesanan_total' => Pesanan::count(),
            'bayar_menunggu' => Pesanan::where('status_bayar', 'menunggu')
                ->where(function ($q) {
                    $q->whereNotNull('bukti_bayar_pengguna')->orWhereNotNull('bukti_bayar_penyedia');
                })->count(),
            'bukti_menunggu' => BuktiPengerjaan::where('status_verifikasi_admin', 'menunggu')->count(),
            'total_transaksi' => Pesanan::where('status_bayar', 'terverifikasi')->sum('estimasi_biaya'),
            'pengajuan_profil' => count(GotchuHelper::allProfilRequests()),
        ];

        $pesananTerbaru = Pesanan::with(['pengguna', 'penyedia', 'jasa'])
            ->orderByDesc('created_at')
            ->take(8)
            ->get();

        return view('admin.dashboard', compact('stats', 'pesananTerbaru', 'isBuka'));
    }

    public function pollDashboard()
    {
        return response()->json([
            'is_buka' => GotchuHelper::isJamOperasional(),
            'akun_menunggu' => Pengguna::where('role', 'pengguna')->where('status_verifikasi', 'menunggu')->count(),
            'bayar_menunggu' => Pesanan::where('status_bayar', 'menunggu')
                ->where(function ($q) {
                    $q->whereNotNull('bukti_bayar_pengguna')->orWhereNotNull('bukti_bayar_penyedia');
                })->count(),
            'bukti_menunggu' => BuktiPengerjaan::where('status_verifikasi_admin', 'menunggu')->count(),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | CRUD Jasa (Hanya di luar jam operasional 08:00–16:00 WIB)
    |--------------------------------------------------------------------------
    */
    public function jasaIndex()
    {
        $daftarJasa = Jasa::withCount('pesanan')->orderBy('id_jasa')->get();
        $isBuka = GotchuHelper::isJamOperasional();

        return view('admin.jasa.index', compact('daftarJasa', 'isBuka'));
    }

    public function jasaStore(Request $request)
    {
        if (GotchuHelper::isJamOperasional()) {
            return back()->with('error', 'CRUD Jasa dikunci selama jam operasional (' . GotchuHelper::jamOperasionalLabel() . ').');
        }

        $validated = $request->validate([
            'nama_jasa' => ['required', 'string', 'max:100'],
            'tipe_jasa' => ['required', 'string', 'max:50'],
            'deskripsi' => ['required', 'string', 'max:1000'],
            'harga_dasar' => ['required', 'numeric', 'min:0'],
            'ilustrasi_foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $path = null;
        if ($request->hasFile('ilustrasi_foto')) {
            $file = $request->file('ilustrasi_foto');
            $path = $file->storeAs('jasa', Str::uuid() . '.' . $file->extension(), 'public');
        }

        Jasa::create([
            'nama_jasa' => $validated['nama_jasa'],
            'tipe_jasa' => $validated['tipe_jasa'],
            'deskripsi' => $validated['deskripsi'],
            'harga_dasar' => $validated['harga_dasar'],
            'ilustrasi_foto' => $path ? 'storage/' . $path : null,
        ]);

        return back()->with('success', 'Data jasa baru berhasil ditambahkan dan cache katalog diperbarui.');
    }

    public function jasaUpdate(Request $request, Jasa $jasa)
    {
        if (GotchuHelper::isJamOperasional()) {
            return back()->with('error', 'CRUD Jasa dikunci selama jam operasional (' . GotchuHelper::jamOperasionalLabel() . ').');
        }

        $validated = $request->validate([
            'nama_jasa' => ['required', 'string', 'max:100'],
            'tipe_jasa' => ['required', 'string', 'max:50'],
            'deskripsi' => ['required', 'string', 'max:1000'],
            'harga_dasar' => ['required', 'numeric', 'min:0'],
            'ilustrasi_foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $payload = [
            'nama_jasa' => $validated['nama_jasa'],
            'tipe_jasa' => $validated['tipe_jasa'],
            'deskripsi' => $validated['deskripsi'],
            'harga_dasar' => $validated['harga_dasar'],
        ];

        if ($request->hasFile('ilustrasi_foto')) {
            $file = $request->file('ilustrasi_foto');
            $path = $file->storeAs('jasa', Str::uuid() . '.' . $file->extension(), 'public');
            $payload['ilustrasi_foto'] = 'storage/' . $path;
        }

        $jasa->update($payload);

        return back()->with('success', 'Tarif dan detail jasa berhasil diperbarui.');
    }

    public function jasaDestroy(Jasa $jasa)
    {
        if (GotchuHelper::isJamOperasional()) {
            return back()->with('error', 'CRUD Jasa dikunci selama jam operasional (' . GotchuHelper::jamOperasionalLabel() . ').');
        }

        if ($jasa->pesanan()->exists()) {
            return back()->with('error', 'Jasa tidak dapat dihapus karena sudah memiliki riwayat pesanan.');
        }

        $jasa->delete();

        return back()->with('success', 'Data jasa berhasil dihapus.');
    }

    /*
    |--------------------------------------------------------------------------
    | Kelola Akun, Verifikasi, Moderasi & Pengajuan Profil Mitra
    |--------------------------------------------------------------------------
    */
    public function penggunaIndex(Request $request)
    {
        $query = Pengguna::query()->orderByDesc('created_at');

        if ($request->filled('role') && in_array($request->query('role'), ['pengguna', 'penyedia_jasa', 'admin'], true)) {
            $query->where('role', $request->query('role'));
        }
        if ($request->filled('status_verifikasi')) {
            $query->where('status_verifikasi', $request->query('status_verifikasi'));
        }

        $users = $query->paginate(15)->withQueryString();
        $pengajuanProfil = GotchuHelper::allProfilRequests();

        return view('admin.pengguna.index', compact('users', 'pengajuanProfil'));
    }

    public function storePenyedia(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', 'unique:pengguna,email'],
            'no_hp' => ['required', 'string', 'max:20'],
            'alamat' => ['nullable', 'string', 'max:1000'],
            'password' => ['required', Password::min(8)],
        ]);

        Pengguna::create([
            'nama_lengkap' => $validated['nama_lengkap'],
            'email' => strtolower(trim($validated['email'])),
            'no_hp' => $validated['no_hp'],
            'alamat' => $validated['alamat'] ?? null,
            'password' => Hash::make($validated['password']),
            'role' => 'penyedia_jasa',
            'status_verifikasi' => 'terverifikasi',
            'status_akun' => 'aktif',
            'data_terkunci' => false,
        ]);

        return back()->with('success', 'Akun Penyedia Jasa (Mitra) baru berhasil dibuat.');
    }

    public function verifikasiAkun(Request $request, Pengguna $pengguna)
    {
        $validated = $request->validate([
            'status_verifikasi' => ['required', 'in:terverifikasi,ditolak'],
            'pesan_peringatan' => ['nullable', 'string', 'max:500'],
        ]);

        $pengguna->update([
            'status_verifikasi' => $validated['status_verifikasi'],
            'pesan_peringatan' => $validated['pesan_peringatan'] ?? $pengguna->pesan_peringatan,
        ]);

        return back()->with('success', "Status verifikasi {$pengguna->nama_lengkap} diperbarui menjadi {$validated['status_verifikasi']}.");
    }

    public function updateStatusAkun(Request $request, Pengguna $pengguna)
    {
        $validated = $request->validate([
            'status_akun' => ['required', 'in:aktif,peringatan,suspend,blokir'],
            'pesan_peringatan' => ['nullable', 'string', 'max:500'],
            'data_terkunci' => ['nullable', 'boolean'],
        ]);

        $pengguna->update([
            'status_akun' => $validated['status_akun'],
            'pesan_peringatan' => $validated['pesan_peringatan'] ?? null,
            'data_terkunci' => $request->boolean('data_terkunci'),
        ]);

        return back()->with('success', "Status akun {$pengguna->nama_lengkap} berhasil diperbarui.");
    }

    public function approveProfil(int $id)
    {
        $draft = GotchuHelper::getProfilRequest($id);
        if (!$draft) {
            return back()->with('error', 'Data pengajuan tidak ditemukan.');
        }

        $mitra = Pengguna::where('id_pengguna', $id)->where('role', 'penyedia_jasa')->firstOrFail();
        $mitra->update([
            'nama_lengkap' => $draft['nama_lengkap'],
            'no_hp' => $draft['no_hp'],
            'alamat' => $draft['alamat'] ?? $mitra->alamat,
        ]);

        GotchuHelper::deleteProfilRequest($id);

        return back()->with('success', "Pengajuan perubahan profil {$mitra->nama_lengkap} disetujui.");
    }

    public function rejectProfil(int $id)
    {
        GotchuHelper::deleteProfilRequest($id);

        return back()->with('success', 'Pengajuan perubahan profil ditolak.');
    }

    /*
    |--------------------------------------------------------------------------
    | Pantau Pesanan (Read-Only Arsip), Verifikasi Bayar & Bukti Pengerjaan
    |--------------------------------------------------------------------------
    */
    public function pesananIndex(Request $request)
    {
        $query = Pesanan::with(['pengguna', 'penyedia', 'jasa', 'buktiPengerjaan'])->orderByDesc('created_at');

        if ($request->filled('status_pesanan')) {
            $query->where('status_pesanan', $request->query('status_pesanan'));
        }
        if ($request->filled('status_bayar')) {
            $query->where('status_bayar', $request->query('status_bayar'));
        }

        $orders = $query->paginate(15)->withQueryString();

        return view('admin.pesanan.index', compact('orders'));
    }

    public function pesananDetail(string $kode)
    {
        $pesanan = Pesanan::with(['pengguna', 'penyedia', 'jasa', 'buktiPengerjaan', 'ulasan'])
            ->where('kode_pesanan', $kode)
            ->firstOrFail();

        return view('admin.pesanan.show', compact('pesanan'));
    }

    public function verifikasiBayar(Request $request, string $kode)
    {
        $pesanan = Pesanan::where('kode_pesanan', $kode)->firstOrFail();

        $validated = $request->validate([
            'status_bayar' => ['required', 'in:terverifikasi,ditolak'],
        ]);

        $update = ['status_bayar' => $validated['status_bayar']];

        $proofPath = $pesanan->metode_bayar === 'qris'
            ? $pesanan->bukti_bayar_pengguna
            : $pesanan->bukti_bayar_penyedia;
        if ($validated['status_bayar'] === 'terverifikasi' && !$proofPath) {
            return back()->with('error', 'Pembayaran belum dapat diverifikasi karena foto buktinya belum diunggah.');
        }

        // Jika QRIS terverifikasi dan masih menunggu_bayar -> baru masuk bursa broadcast mitra
        if (
            $validated['status_bayar'] === 'terverifikasi'
            && $pesanan->metode_bayar === 'qris'
            && $pesanan->status_pesanan === 'menunggu_bayar'
        ) {
            $update['status_pesanan'] = 'menunggu_konfirmasi';
        }

        $pesanan->update($update);

        $msg = $validated['status_bayar'] === 'terverifikasi'
            ? "Pembayaran pesanan {$pesanan->kode_pesanan} terverifikasi."
            : "Pembayaran pesanan {$pesanan->kode_pesanan} ditolak. Pengirim akan diminta upload ulang.";

        return back()->with('success', $msg);
    }

    public function verifikasiBuktiKerja(Request $request, BuktiPengerjaan $bukti)
    {
        $validated = $request->validate([
            'status_verifikasi_admin' => ['required', 'in:disetujui,ditolak'],
            'keterangan' => ['nullable', 'string', 'max:500'],
        ]);

        $bukti->update([
            'status_verifikasi_admin' => $validated['status_verifikasi_admin'],
            'keterangan' => $validated['keterangan'] ?? $bukti->keterangan,
        ]);

        $msg = $validated['status_verifikasi_admin'] === 'disetujui'
            ? 'Bukti pengerjaan disetujui. Penyedia jasa kini dapat menyelesaikan pesanan.'
            : 'Bukti pengerjaan ditolak. Foto akan disimpan 7 hari lalu dihapus otomatis.';

        return back()->with('success', $msg);
    }

    public function ulasanIndex()
    {
        $ulasan = Ulasan::with(['pesanan', 'pengguna', 'penyedia'])
            ->orderByDesc('created_at')
            ->paginate(15);

        return view('admin.ulasan.index', compact('ulasan'));
    }
}
