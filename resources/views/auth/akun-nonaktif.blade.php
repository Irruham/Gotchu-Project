@extends('layouts.app')

@section('title', 'Akun Dibatasi - Gotchu')

@section('content')
<div class="max-w-lg mx-auto px-4 py-16">
    <div class="bg-white rounded-3xl border border-red-200 p-8 text-center shadow-sm space-y-4">
        <div class="w-14 h-14 rounded-2xl bg-red-50 text-red-600 flex items-center justify-center mx-auto">
            <i data-lucide="shield-alert" class="w-7 h-7"></i>
        </div>
        <h1 class="text-2xl font-extrabold text-slate-900">Akun Sedang {{ ucfirst($user->status_akun ?? 'Nonaktif') }}</h1>
        <p class="text-sm text-slate-600">
            {{ $user->pesan_peringatan ?: 'Akses fitur utama akun Anda dibatasi sementara oleh Admin. Silakan hubungi CS WhatsApp untuk informasi lebih lanjut atau pengajuan banding.' }}
        </p>
        <div class="flex flex-col sm:flex-row gap-3 justify-center pt-2">
            <a href="{{ $waLink }}" target="_blank" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-sm font-semibold">
                <i data-lucide="message-circle" class="w-4 h-4"></i>
                <span>Hubungi CS WhatsApp</span>
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full px-5 py-2.5 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-sm font-semibold">
                    Keluar
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
