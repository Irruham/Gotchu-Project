@extends('layouts.app')

@section('title', 'Investigasi Pesanan ' . $pesanan->kode_pesanan . ' - Admin Gotchu')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div>
        <a href="{{ route('admin.pesanan.index') }}" class="text-xs font-semibold text-slate-500 hover:text-[#004ac6]">&larr; Kembali ke Arsip Pesanan</a>
        <h1 class="text-2xl font-extrabold text-[#131b2e] mt-1">{{ $pesanan->kode_pesanan }} — {{ $pesanan->jasa->nama_jasa ?? '-' }}</h1>
        <p class="text-xs text-slate-500">Status Pesanan: <strong class="uppercase">{{ str_replace('_', ' ', $pesanan->status_pesanan) }}</strong> • Status Bayar: <strong class="uppercase">{{ $pesanan->status_bayar }}</strong></p>
    </div>

    <!-- Detail Baca-Saja -->
    <div class="bg-white rounded-2xl border border-slate-200 p-5 space-y-3 text-xs">
        <h2 class="text-sm font-bold text-slate-900">Detail Pesanan (Read-Only Arsip)</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
            <div>Pengguna: <strong>{{ $pesanan->pengguna->nama_lengkap ?? '-' }}</strong> ({{ $pesanan->pengguna->no_hp ?? '-' }})</div>
            <div>Mitra: <strong>{{ $pesanan->penyedia->nama_lengkap ?? 'Belum ada' }}</strong></div>
            <div>Metode Bayar: <strong class="uppercase">{{ $pesanan->metode_bayar }}</strong></div>
            <div>Estimasi Biaya: <strong class="text-[#004ac6]">Rp{{ number_format($pesanan->estimasi_biaya, 0, ',', '.') }}</strong></div>
        </div>
        <div class="bg-slate-50 p-3 rounded-xl whitespace-pre-line text-slate-700">{{ $pesanan->catatan_pesanan }}</div>
    </div>

    <!-- Verifikasi Pembayaran -->
    <div class="bg-white rounded-2xl border border-slate-200 p-5 space-y-3">
        <h2 class="text-sm font-bold text-slate-900">Verifikasi Bukti Pembayaran</h2>
        <div class="flex flex-wrap gap-4 text-xs">
            @if($pesanan->bukti_bayar_pengguna)
                <div>
                    <div class="font-semibold mb-1">Bukti QRIS (Pengguna):</div>
                    <a href="{{ route('media.pembayaran', [$pesanan->id_pesanan, 'pengguna']) }}" target="_blank" rel="noopener">
                        <img src="{{ route('media.pembayaran', [$pesanan->id_pesanan, 'pengguna']) }}" alt="Bukti QRIS" class="w-40 h-40 object-cover rounded-xl border" loading="lazy">
                    </a>
                </div>
            @endif
            @if($pesanan->bukti_bayar_penyedia)
                <div>
                    <div class="font-semibold mb-1">Bukti Terima Tunai (Mitra):</div>
                    <a href="{{ route('media.pembayaran', [$pesanan->id_pesanan, 'penyedia']) }}" target="_blank" rel="noopener">
                        <img src="{{ route('media.pembayaran', [$pesanan->id_pesanan, 'penyedia']) }}" alt="Bukti Tunai" class="w-40 h-40 object-cover rounded-xl border" loading="lazy">
                    </a>
                </div>
            @endif
            @if(!$pesanan->bukti_bayar_pengguna && !$pesanan->bukti_bayar_penyedia)
                <p class="text-slate-400">Belum ada foto bukti pembayaran.</p>
            @endif
        </div>

        <form action="{{ route('admin.pesanan.verifikasi-bayar', $pesanan->kode_pesanan) }}" method="POST" class="flex flex-wrap gap-2 pt-2">
            @csrf
            <button type="submit" name="status_bayar" value="terverifikasi" class="px-4 py-2 rounded-xl bg-emerald-600 text-white text-xs font-bold">Verifikasi Lunas</button>
            <button type="submit" name="status_bayar" value="ditolak" class="px-4 py-2 rounded-xl bg-red-50 text-red-700 text-xs font-bold">Tolak (Minta Upload Ulang)</button>
        </form>
    </div>

    <!-- Verifikasi Bukti Pengerjaan -->
    <div class="bg-white rounded-2xl border border-slate-200 p-5 space-y-3">
        <h2 class="text-sm font-bold text-slate-900">Verifikasi Bukti Pengerjaan</h2>
        @forelse($pesanan->buktiPengerjaan as $b)
            <div class="p-3 rounded-xl border border-slate-100 flex flex-col sm:flex-row gap-4 justify-between items-start text-xs">
                <div class="flex gap-3">
                    @if($b->foto_pengerjaan)
                        <a href="{{ route('media.bukti-kerja', $b->id_bukti_pengerjaan) }}" target="_blank" rel="noopener">
                            <img src="{{ route('media.bukti-kerja', $b->id_bukti_pengerjaan) }}" alt="Bukti Kerja" class="w-24 h-24 object-cover rounded-lg" loading="lazy">
                        </a>
                    @else
                        <div class="w-24 h-24 rounded-lg bg-slate-100 flex items-center justify-center text-[10px] text-slate-400 text-center p-1">Dihapus (&gt;7 hari)</div>
                    @endif
                    <div class="space-y-1">
                        <span class="px-2 py-0.5 rounded-full font-bold uppercase {{ $b->status_verifikasi_admin === 'disetujui' ? 'bg-emerald-100 text-emerald-700' : ($b->status_verifikasi_admin === 'ditolak' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700') }}">{{ $b->status_verifikasi_admin }}</span>
                        <p class="text-slate-700">{{ $b->keterangan ?: '-' }}</p>
                    </div>
                </div>
                <form action="{{ route('admin.bukti-kerja.verifikasi', $b->id_bukti_pengerjaan) }}" method="POST" class="flex flex-col gap-1.5 shrink-0">
                    @csrf
                    <input type="text" name="keterangan" placeholder="Catatan admin..." class="px-2.5 py-1 border border-slate-200 rounded-lg">
                    <div class="flex gap-1.5">
                        <button type="submit" name="status_verifikasi_admin" value="disetujui" class="px-3 py-1 rounded-lg bg-emerald-600 text-white font-semibold">Setujui</button>
                        <button type="submit" name="status_verifikasi_admin" value="ditolak" class="px-3 py-1 rounded-lg bg-red-50 text-red-700 font-semibold">Tolak</button>
                    </div>
                </form>
            </div>
        @empty
            <p class="text-xs text-slate-400">Belum ada bukti pengerjaan.</p>
        @endforelse
    </div>

    <!-- Arsip Ulasan Read-Only -->
    @if($pesanan->ulasan)
        <div class="bg-white rounded-2xl border border-slate-200 p-5 text-xs space-y-1">
            <h2 class="text-sm font-bold text-slate-900">Arsip Ulasan (Read-Only)</h2>
            <div class="text-amber-500 font-bold">{{ str_repeat('★', $pesanan->ulasan->rating) }} ({{ $pesanan->ulasan->rating }}/5)</div>
            <p class="text-slate-700">{{ $pesanan->ulasan->ulasan ?: '-' }}</p>
        </div>
    @endif
</div>
@endsection
