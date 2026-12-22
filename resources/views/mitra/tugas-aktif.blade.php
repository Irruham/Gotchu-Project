@extends('layouts.app')

@section('title', 'Tugas Aktif - Mitra Gotchu')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div>
        <h1 class="text-2xl font-extrabold text-[#131b2e]">Tugas Aktif</h1>
        <p class="text-sm text-slate-500">Unggah bukti pengerjaan. Pesanan baru bisa ditandai <strong>Selesai</strong> setelah Admin menyetujui bukti pengerjaan.</p>
    </div>

    @forelse($orders as $o)
        @php
            $approved = $o->buktiPengerjaan->contains('status_verifikasi_admin', 'disetujui');
            $waPemesan = \App\Support\GotchuHelper::waLink($o->pengguna?->no_hp, "Halo, saya mitra Gotchu untuk pesanan {$o->kode_pesanan}.");
            $waCs = \App\Support\GotchuHelper::csWaLink("Halo CS Gotchu, laporan terkait pesanan {$o->kode_pesanan}.");
        @endphp
        <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-slate-100">
                <div>
                    <span class="font-mono text-xs font-bold text-[#004ac6]">{{ $o->kode_pesanan }}</span>
                    <h2 class="text-base font-bold text-slate-900">{{ $o->jasa->nama_jasa ?? '-' }}</h2>
                    <p class="text-xs text-slate-500">Pemesan: <strong>{{ $o->pengguna->nama_lengkap ?? '-' }}</strong> ({{ $o->pengguna->no_hp ?? '-' }}) • Metode: <strong class="uppercase">{{ $o->metode_bayar }}</strong></p>
                </div>
                <div class="flex gap-2">
                    <a href="{{ $waPemesan }}" target="_blank" class="px-3 py-1.5 rounded-lg bg-emerald-600 text-white text-xs font-semibold">WA Pengguna</a>
                    <a href="{{ $waCs }}" target="_blank" class="px-3 py-1.5 rounded-lg bg-slate-100 text-slate-700 text-xs font-semibold">Lapor CS</a>
                </div>
            </div>

            <p class="text-xs text-slate-700 bg-slate-50 rounded-xl p-3 whitespace-pre-line">{{ $o->catatan_pesanan }}</p>

            <!-- Daftar Bukti Kerja -->
            <div class="space-y-2">
                <h3 class="text-xs font-bold uppercase text-slate-500">Riwayat Bukti Pengerjaan ({{ $o->buktiPengerjaan->count() }})</h3>
                @foreach($o->buktiPengerjaan as $b)
                    <div class="p-3 rounded-xl border border-slate-100 flex items-center gap-3 text-xs">
                        @if($b->foto_pengerjaan)
                            <img src="{{ route('media.bukti-kerja', $b->id_bukti_pengerjaan) }}" alt="Bukti" class="w-16 h-16 rounded-lg object-cover" loading="lazy">
                        @endif
                        <div>
                            <span class="px-2 py-0.5 rounded-full font-bold uppercase {{ $b->status_verifikasi_admin === 'disetujui' ? 'bg-emerald-100 text-emerald-700' : ($b->status_verifikasi_admin === 'ditolak' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700') }}">{{ $b->status_verifikasi_admin }}</span>
                            <p class="text-slate-600 mt-1">{{ $b->keterangan ?: '-' }}</p>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-2 border-t border-slate-100">
                <!-- Upload Bukti Kerja -->
                <form action="{{ route('mitra.pesanan.bukti-kerja', $o->kode_pesanan) }}" method="POST" enctype="multipart/form-data" class="space-y-2">
                    @csrf
                    <label class="block text-xs font-bold text-slate-700">Upload Foto Bukti Pengerjaan</label>
                    <input type="file" name="foto_pengerjaan" accept="image/jpeg,image/png,image/webp" required class="w-full text-xs">
                    <input type="text" name="keterangan" placeholder="Keterangan singkat..." class="w-full px-3 py-1.5 text-xs border border-slate-200 rounded-lg">
                    <button type="submit" {{ !$isBuka ? 'disabled' : '' }} class="px-3.5 py-2 rounded-lg bg-[#004ac6] disabled:bg-slate-300 text-white text-xs font-semibold">Kirim Bukti Kerja</button>
                </form>

                <!-- Upload Bukti Terima Tunai (khusus metode tunai) -->
                @if($o->metode_bayar === 'tunai')
                    <form action="{{ route('mitra.pesanan.bukti-tunai', $o->kode_pesanan) }}" method="POST" enctype="multipart/form-data" class="space-y-2">
                        @csrf
                        <label class="block text-xs font-bold text-slate-700">Upload Bukti Terima Tunai (Status Bayar: {{ $o->status_bayar }})</label>
                        <input type="file" name="bukti_bayar_penyedia" accept="image/jpeg,image/png,image/webp" required class="w-full text-xs">
                        <button type="submit" class="px-3.5 py-2 rounded-lg bg-emerald-600 text-white text-xs font-semibold">Kirim Bukti Tunai</button>
                    </form>
                @endif
            </div>

            <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-3">
                <span class="text-xs text-slate-500">
                    {{ $approved ? 'Bukti pengerjaan sudah disetujui Admin.' : 'Menunggu persetujuan bukti pengerjaan oleh Admin.' }}
                </span>
                <form action="{{ route('mitra.pesanan.selesai', $o->kode_pesanan) }}" method="POST">
                    @csrf
                    <button type="submit" {{ !$approved ? 'disabled' : '' }}
                            class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 disabled:bg-slate-300 disabled:cursor-not-allowed text-white text-xs font-bold">
                        Tandai Selesai
                    </button>
                </form>
            </div>
        </div>
    @empty
        <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center text-sm text-slate-500">
            Tidak ada tugas aktif.
        </div>
    @endforelse
</div>
@endsection
