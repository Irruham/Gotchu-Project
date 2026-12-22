@extends('layouts.app')

@section('title', 'Riwayat Pesanan - Gotchu')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-extrabold text-[#131b2e]">Riwayat &amp; Status Pesanan</h1>
            <p class="text-sm text-slate-500">Pantau seluruh pesanan Anda dan berikan ulasan setelah selesai.</p>
        </div>
        <a href="{{ route('pengguna.pesanan.create') }}" class="px-4 py-2 rounded-xl bg-[#004ac6] text-white text-xs font-semibold">+ Pesan Baru</a>
    </div>

    <div class="space-y-3">
        @forelse($pesanan as $p)
            <div class="bg-white rounded-2xl border border-slate-200 p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div class="space-y-1">
                    <div class="flex flex-wrap items-center gap-2 text-xs">
                        <span class="font-mono font-bold text-[#004ac6] bg-[#f2f3ff] px-2 py-0.5 rounded">{{ $p->kode_pesanan }}</span>
                        <span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-700 font-semibold uppercase">{{ str_replace('_', ' ', $p->status_pesanan) }}</span>
                        <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-semibold uppercase">Bayar: {{ $p->status_bayar }}</span>
                    </div>
                    <h3 class="text-base font-bold text-slate-900">{{ $p->jasa->nama_jasa ?? '-' }}</h3>
                    <p class="text-xs text-slate-500 line-clamp-1">{{ $p->catatan_pesanan }}</p>
                </div>
                <div class="flex items-center gap-4 shrink-0">
                    <span class="font-heading font-extrabold text-[#004ac6]">Rp{{ number_format($p->estimasi_biaya, 0, ',', '.') }}</span>
                    <a href="{{ route('pengguna.pesanan.show', $p->kode_pesanan) }}" class="px-3.5 py-2 rounded-xl bg-[#f2f3ff] hover:bg-[#dae2fd] text-[#004ac6] text-xs font-bold">Detail</a>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center text-sm text-slate-500">Belum ada pesanan.</div>
        @endforelse
    </div>

    <div>{{ $pesanan->links() }}</div>
</div>
@endsection
