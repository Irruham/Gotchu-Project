@extends('layouts.app')

@section('title', 'Riwayat Pekerjaan & Ulasan - Mitra Gotchu')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <h1 class="text-2xl font-extrabold text-[#131b2e]">Riwayat Pekerjaan &amp; Ulasan</h1>

    <div class="space-y-3">
        @forelse($orders as $o)
            <div class="bg-white rounded-2xl border border-slate-200 p-5 space-y-2">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div class="text-sm font-bold text-slate-900">
                        <span class="font-mono text-xs text-[#004ac6] mr-2">{{ $o->kode_pesanan }}</span>
                        {{ $o->jasa->nama_jasa ?? '-' }}
                    </div>
                    <span class="font-heading font-extrabold text-[#006058]">+ Rp{{ number_format($o->estimasi_biaya, 0, ',', '.') }}</span>
                </div>
                <div class="text-xs text-slate-500">Pemesan: {{ $o->pengguna->nama_lengkap ?? '-' }} • {{ optional($o->updated_at)->format('d M Y H:i') }} WIB</div>
                @if($o->ulasan)
                    <div class="p-3 rounded-xl bg-amber-50/70 border border-amber-200 text-xs">
                        <strong class="text-amber-600">{{ str_repeat('★', $o->ulasan->rating) }} ({{ $o->ulasan->rating }}/5)</strong>
                        <span class="text-slate-700 ml-1">{{ $o->ulasan->ulasan ?: '-' }}</span>
                    </div>
                @endif
            </div>
        @empty
            <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center text-sm text-slate-500">Belum ada pekerjaan selesai.</div>
        @endforelse
    </div>

    <div>{{ $orders->links() }}</div>
</div>
@endsection
