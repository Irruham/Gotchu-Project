@extends('layouts.app')

@section('title', 'Arsip Ulasan - Admin Gotchu')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div>
        <h1 class="text-2xl font-extrabold text-[#131b2e]">Arsip Ulasan Pengguna</h1>
        <p class="text-sm text-slate-500">Bersifat baca-saja — Admin tidak dapat mengubah atau menghapus isi ulasan pengguna.</p>
    </div>

    <div class="space-y-3">
        @forelse($ulasan as $u)
            <div class="bg-white rounded-2xl border border-slate-200 p-5 space-y-1 text-xs">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <span class="font-mono font-bold text-[#004ac6]">{{ $u->pesanan->kode_pesanan ?? '-' }}</span>
                        <span class="text-slate-600 ml-2">{{ $u->pengguna->nama_lengkap ?? '-' }} &rarr; <strong>{{ $u->penyedia->nama_lengkap ?? '-' }}</strong></span>
                    </div>
                    <span class="text-amber-500 font-bold">{{ str_repeat('★', $u->rating) }} ({{ $u->rating }}/5)</span>
                </div>
                <p class="text-slate-700 pt-1">{{ $u->ulasan ?: 'Tanpa komentar.' }}</p>
                <div class="text-slate-400">{{ optional($u->created_at)->format('d M Y H:i') }} WIB</div>
            </div>
        @empty
            <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center text-sm text-slate-500">Belum ada ulasan.</div>
        @endforelse
    </div>

    <div>{{ $ulasan->links() }}</div>
</div>
@endsection
