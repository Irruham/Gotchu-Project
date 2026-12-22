@extends('layouts.app')

@section('title', 'Dashboard Mitra - Gotchu')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-[#131b2e]">Dashboard Mitra — {{ $user->nama_lengkap }}</h1>
            <p class="text-sm text-slate-500">Status operasional: <strong>{{ $isBuka ? 'Buka' : 'Tutup' }}</strong> ({{ \App\Support\GotchuHelper::jamOperasionalLabel() }})</p>
        </div>
        <a href="{{ route('mitra.pesanan-masuk') }}" class="px-4 py-2.5 rounded-xl bg-[#004ac6] text-white text-sm font-semibold self-start">
            Buka Pesanan Masuk ({{ $pesananMasukCount }})
        </a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-5">
            <span class="text-xs font-semibold text-slate-400 uppercase">Pesanan Masuk</span>
            <div class="font-heading text-2xl font-extrabold text-[#004ac6] mt-1">{{ $pesananMasukCount }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5">
            <span class="text-xs font-semibold text-slate-400 uppercase">Tugas Aktif</span>
            <div class="font-heading text-2xl font-extrabold text-amber-600 mt-1">{{ $tugasAktif->count() }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5">
            <span class="text-xs font-semibold text-slate-400 uppercase">Total Pendapatan</span>
            <div class="font-heading text-2xl font-extrabold text-[#006058] mt-1">Rp{{ number_format($totalPendapatan, 0, ',', '.') }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5">
            <span class="text-xs font-semibold text-slate-400 uppercase">Rating &amp; Selesai</span>
            <div class="font-heading text-2xl font-extrabold text-slate-900 mt-1">{{ $ratingAvg ? number_format($ratingAvg, 1) : '-' }} ★ <span class="text-sm font-normal text-slate-500">({{ $totalSelesai }})</span></div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 p-5 space-y-3">
        <div class="flex items-center justify-between">
            <h2 class="text-base font-bold text-slate-900">Tugas Sedang Dikerjakan</h2>
            <a href="{{ route('mitra.tugas-aktif') }}" class="text-xs font-semibold text-[#004ac6] hover:underline">Kelola &rarr;</a>
        </div>
        @forelse($tugasAktif as $o)
            <div class="p-4 rounded-xl bg-[#f2f3ff] flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <span class="font-mono text-xs font-bold text-[#004ac6]">{{ $o->kode_pesanan }}</span>
                    <div class="font-bold text-sm text-slate-900">{{ $o->jasa->nama_jasa ?? '-' }} — {{ $o->pengguna->nama_lengkap ?? '-' }}</div>
                </div>
                <a href="{{ route('mitra.tugas-aktif') }}" class="px-3.5 py-1.5 rounded-lg bg-[#004ac6] text-white text-xs font-semibold self-start sm:self-auto">Proses</a>
            </div>
        @empty
            <p class="text-xs text-slate-400">Belum ada tugas aktif.</p>
        @endforelse
    </div>
</div>
@endsection
