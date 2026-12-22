@extends('layouts.app')

@section('title', 'Profil & Pengajuan Perubahan - Mitra Gotchu')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div>
        <h1 class="text-2xl font-extrabold text-[#131b2e]">Profil Mitra</h1>
        <p class="text-sm text-slate-500">Perubahan profil Mitra memerlukan persetujuan Admin sebelum diterapkan.</p>
    </div>

    @if($pengajuan)
        <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 text-xs space-y-1">
            <div class="font-bold">Pengajuan Perubahan Sedang Menunggu Persetujuan Admin</div>
            <div>Nama baru: <strong>{{ $pengajuan['nama_lengkap'] }}</strong> • No HP: <strong>{{ $pengajuan['no_hp'] }}</strong></div>
            <div>Diajukan pada: {{ $pengajuan['diajukan_pada'] ?? '-' }}</div>
        </div>
    @endif

    <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
        <div class="text-xs text-slate-500">
            Data saat ini: <strong>{{ $user->nama_lengkap }}</strong> • {{ $user->email }} • {{ $user->no_hp }}
        </div>

        <form action="{{ route('mitra.profil.ajukan') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap Baru</label>
                <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $pengajuan['nama_lengkap'] ?? $user->nama_lengkap) }}" required class="w-full px-3.5 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">No. HP / WhatsApp Baru</label>
                <input type="text" name="no_hp" value="{{ old('no_hp', $pengajuan['no_hp'] ?? $user->no_hp) }}" required class="w-full px-3.5 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Alamat Baru</label>
                <textarea name="alamat" rows="2" class="w-full px-3.5 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl">{{ old('alamat', $pengajuan['alamat'] ?? $user->alamat) }}</textarea>
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Alasan Pengajuan (opsional)</label>
                <input type="text" name="alasan" value="{{ old('alasan', $pengajuan['alasan'] ?? '') }}" class="w-full px-3.5 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl">
            </div>
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#004ac6] hover:bg-[#1d4ed8] text-white text-sm font-semibold">Ajukan Perubahan ke Admin</button>
        </form>
    </div>
</div>
@endsection
