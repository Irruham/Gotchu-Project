@extends('layouts.app')

@section('title', 'Profil Saya - Gotchu')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-2xl font-extrabold text-[#131b2e] mb-1">Profil Pengguna</h1>
    <p class="text-sm text-slate-500 mb-6">Perbarui data pribadi dan password akun Anda.</p>

    <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
        <div class="flex flex-wrap gap-2 text-xs">
            <span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-700">Verifikasi: <strong>{{ $user->status_verifikasi }}</strong></span>
            <span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-700">Status Akun: <strong>{{ $user->status_akun }}</strong></span>
            @if($user->data_terkunci)
                <span class="px-2.5 py-1 rounded-full bg-red-100 text-red-700 font-semibold">Data Dikunci Admin</span>
            @endif
        </div>

        <form action="{{ route('pengguna.profil.update') }}" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Email (tidak dapat diubah)</label>
                <input type="email" value="{{ $user->email }}" disabled class="w-full px-3.5 py-2 text-sm bg-slate-100 border border-slate-200 rounded-xl text-slate-500">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap</label>
                <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $user->nama_lengkap) }}" required {{ $user->data_terkunci ? 'disabled' : '' }} class="w-full px-3.5 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">No. HP / WhatsApp</label>
                <input type="text" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}" required {{ $user->data_terkunci ? 'disabled' : '' }} class="w-full px-3.5 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Alamat</label>
                <textarea name="alamat" rows="3" {{ $user->data_terkunci ? 'disabled' : '' }} class="w-full px-3.5 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl">{{ old('alamat', $user->alamat) }}</textarea>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t border-slate-100">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Password Baru (opsional)</label>
                    <input type="password" name="password" {{ $user->data_terkunci ? 'disabled' : '' }} class="w-full px-3.5 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl" placeholder="Min 8 karakter">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Konfirmasi Password Baru</label>
                    <input type="password" name="password_confirmation" {{ $user->data_terkunci ? 'disabled' : '' }} class="w-full px-3.5 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl">
                </div>
            </div>
            @if(!$user->data_terkunci)
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#004ac6] hover:bg-[#1d4ed8] text-white text-sm font-semibold">Simpan Perubahan</button>
            @endif
        </form>
    </div>
</div>
@endsection
