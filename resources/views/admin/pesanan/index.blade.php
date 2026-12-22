@extends('layouts.app')

@section('title', 'Arsip & Pantau Pesanan - Admin Gotchu')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-extrabold text-[#131b2e]">Pantau &amp; Arsip Pesanan</h1>
            <p class="text-sm text-slate-500">Riwayat &amp; detail pesanan bersifat baca-saja untuk investigasi dan arsip.</p>
        </div>
        <div class="flex flex-wrap gap-1.5 text-xs font-semibold">
            <a href="{{ route('admin.pesanan.index') }}" class="px-3 py-1.5 rounded-lg {{ !request('status_pesanan') && !request('status_bayar') ? 'bg-[#004ac6] text-white' : 'bg-white border border-slate-200' }}">Semua</a>
            <a href="{{ route('admin.pesanan.index', ['status_bayar' => 'menunggu']) }}" class="px-3 py-1.5 rounded-lg {{ request('status_bayar') === 'menunggu' ? 'bg-amber-600 text-white' : 'bg-white border border-slate-200' }}">Bayar Menunggu</a>
            <a href="{{ route('admin.pesanan.index', ['status_pesanan' => 'diproses']) }}" class="px-3 py-1.5 rounded-lg {{ request('status_pesanan') === 'diproses' ? 'bg-indigo-600 text-white' : 'bg-white border border-slate-200' }}">Diproses</a>
            <a href="{{ route('admin.pesanan.index', ['status_pesanan' => 'selesai']) }}" class="px-3 py-1.5 rounded-lg {{ request('status_pesanan') === 'selesai' ? 'bg-emerald-600 text-white' : 'bg-white border border-slate-200' }}">Selesai</a>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="bg-slate-50 text-slate-500 uppercase border-b border-slate-200">
                <tr>
                    <th class="p-3.5">Kode</th>
                    <th class="p-3.5">Pengguna</th>
                    <th class="p-3.5">Jasa</th>
                    <th class="p-3.5">Mitra</th>
                    <th class="p-3.5">Biaya</th>
                    <th class="p-3.5">Bayar</th>
                    <th class="p-3.5">Status</th>
                    <th class="p-3.5 text-right">Detail</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($orders as $o)
                    <tr>
                        <td class="p-3.5 font-mono font-bold text-[#004ac6]">{{ $o->kode_pesanan }}</td>
                        <td class="p-3.5">{{ $o->pengguna->nama_lengkap ?? '-' }}</td>
                        <td class="p-3.5">{{ $o->jasa->nama_jasa ?? '-' }}</td>
                        <td class="p-3.5">{{ $o->penyedia->nama_lengkap ?? 'Broadcast' }}</td>
                        <td class="p-3.5 font-bold">Rp{{ number_format($o->estimasi_biaya, 0, ',', '.') }}</td>
                        <td class="p-3.5 uppercase">{{ $o->metode_bayar }} ({{ $o->status_bayar }})</td>
                        <td class="p-3.5 uppercase font-semibold">{{ str_replace('_', ' ', $o->status_pesanan) }}</td>
                        <td class="p-3.5 text-right"><a href="{{ route('admin.pesanan.show', $o->kode_pesanan) }}" class="text-[#004ac6] font-bold hover:underline">Buka</a></td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="p-8 text-center text-slate-400">Tidak ada pesanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>{{ $orders->links() }}</div>
</div>
@endsection
