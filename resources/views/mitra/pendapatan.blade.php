@extends('layouts.app')

@section('title', 'Informasi Pendapatan - Mitra Gotchu')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <h1 class="text-2xl font-extrabold text-[#131b2e]">Informasi Pendapatan</h1>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-5">
            <span class="text-xs font-semibold text-slate-400 uppercase">Minggu Ini</span>
            <div class="font-heading text-2xl font-extrabold text-[#004ac6] mt-1">Rp{{ number_format($mingguIni, 0, ',', '.') }}</div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5">
            <span class="text-xs font-semibold text-slate-400 uppercase">Bulan Ini</span>
            <div class="font-heading text-2xl font-extrabold text-[#006058] mt-1">Rp{{ number_format($bulanIni, 0, ',', '.') }}</div>
        </div>
        <div class="bg-[#004ac6] text-white rounded-2xl p-5">
            <span class="text-xs font-semibold text-blue-200 uppercase">Total Akumulasi</span>
            <div class="font-heading text-2xl font-extrabold mt-1">Rp{{ number_format($total, 0, ',', '.') }}</div>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase">
                <tr>
                    <th class="p-3.5">Kode</th>
                    <th class="p-3.5">Jasa</th>
                    <th class="p-3.5">Metode</th>
                    <th class="p-3.5">Tanggal</th>
                    <th class="p-3.5 text-right">Nominal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($rincian as $r)
                    <tr>
                        <td class="p-3.5 font-mono font-bold text-[#004ac6]">{{ $r->kode_pesanan }}</td>
                        <td class="p-3.5">{{ $r->jasa->nama_jasa ?? '-' }}</td>
                        <td class="p-3.5 uppercase">{{ $r->metode_bayar }}</td>
                        <td class="p-3.5 text-slate-500">{{ optional($r->updated_at)->format('d/m/Y H:i') }}</td>
                        <td class="p-3.5 text-right font-bold text-[#006058]">Rp{{ number_format($r->estimasi_biaya, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="p-8 text-center text-slate-400">Belum ada pendapatan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>{{ $rincian->links() }}</div>
</div>
@endsection
