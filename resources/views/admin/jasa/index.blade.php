@extends('layouts.app')

@section('title', 'Kelola Data Jasa & Tarif Flat - Admin Gotchu')

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div>
        <h1 class="text-2xl font-extrabold text-[#131b2e]">Kelola Data Jasa &amp; Tarif Flat</h1>
        <p class="text-sm text-slate-500">Hanya dapat diubah di luar jam operasional ({{ \App\Support\GotchuHelper::jamOperasionalLabel() }}).</p>
    </div>

    @if($isBuka)
        <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 text-sm">
            Saat ini sedang <strong>jam operasional</strong>. Fitur tambah, ubah, dan hapus data jasa <strong>terkunci</strong>.
        </div>
    @endif

    <!-- Form Tambah Jasa -->
    <div class="bg-white rounded-2xl border border-slate-200 p-5">
        <h2 class="text-sm font-bold text-slate-900 mb-3">Tambah Jasa Baru</h2>
        <form action="{{ route('admin.jasa.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-3 text-xs">
            @csrf
            <input type="text" name="nama_jasa" placeholder="Nama Jasa" required {{ $isBuka ? 'disabled' : '' }} class="px-3 py-2 border border-slate-200 rounded-xl">
            <input type="text" name="tipe_jasa" placeholder="Tipe / Kategori Jasa" required {{ $isBuka ? 'disabled' : '' }} class="px-3 py-2 border border-slate-200 rounded-xl">
            <input type="number" name="harga_dasar" placeholder="Tarif Flat (Rp)" min="0" step="1000" required {{ $isBuka ? 'disabled' : '' }} class="px-3 py-2 border border-slate-200 rounded-xl">
            <input type="file" name="ilustrasi_foto" accept="image/jpeg,image/png,image/webp" {{ $isBuka ? 'disabled' : '' }} class="px-3 py-1.5 border border-slate-200 rounded-xl">
            <textarea name="deskripsi" rows="2" placeholder="Deskripsi cakupan layanan..." required {{ $isBuka ? 'disabled' : '' }} class="md:col-span-2 px-3 py-2 border border-slate-200 rounded-xl"></textarea>
            <div class="md:col-span-2">
                <button type="submit" {{ $isBuka ? 'disabled' : '' }} class="px-4 py-2 rounded-xl bg-[#004ac6] disabled:bg-slate-300 text-white font-semibold">Tambah Jasa</button>
            </div>
        </form>
    </div>

    <!-- Daftar Jasa -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        @foreach($daftarJasa as $j)
            <div class="bg-white rounded-2xl border border-slate-200 p-5 space-y-3">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <span class="text-[10px] uppercase font-bold text-[#006058] bg-emerald-50 px-2 py-0.5 rounded-full">{{ $j->tipe_jasa }}</span>
                        <h3 class="text-base font-bold text-slate-900 mt-1">{{ $j->nama_jasa }}</h3>
                        <p class="text-xs text-slate-500">{{ $j->pesanan_count }} pesanan terkait</p>
                    </div>
                    @if($j->ilustrasi_foto)
                        <img src="{{ asset($j->ilustrasi_foto) }}" alt="{{ $j->nama_jasa }}" class="w-16 h-16 rounded-xl object-cover shrink-0" loading="lazy">
                    @endif
                </div>

                <form action="{{ route('admin.jasa.update', $j->id_jasa) }}" method="POST" enctype="multipart/form-data" class="space-y-2 text-xs pt-2 border-t border-slate-100">
                    @csrf
                    @method('PUT')
                    <div class="grid grid-cols-2 gap-2">
                        <input type="text" name="nama_jasa" value="{{ $j->nama_jasa }}" required {{ $isBuka ? 'disabled' : '' }} class="px-2.5 py-1.5 border border-slate-200 rounded-lg">
                        <input type="text" name="tipe_jasa" value="{{ $j->tipe_jasa }}" required {{ $isBuka ? 'disabled' : '' }} class="px-2.5 py-1.5 border border-slate-200 rounded-lg">
                    </div>
                    <input type="number" name="harga_dasar" value="{{ intval($j->harga_dasar) }}" min="0" step="1000" required {{ $isBuka ? 'disabled' : '' }} class="w-full px-2.5 py-1.5 border border-slate-200 rounded-lg font-bold text-[#004ac6]">
                    <textarea name="deskripsi" rows="2" required {{ $isBuka ? 'disabled' : '' }} class="w-full px-2.5 py-1.5 border border-slate-200 rounded-lg">{{ $j->deskripsi }}</textarea>
                    <input type="file" name="ilustrasi_foto" accept="image/jpeg,image/png,image/webp" {{ $isBuka ? 'disabled' : '' }} class="w-full">
                    <div class="flex items-center justify-between pt-1">
                        <button type="submit" {{ $isBuka ? 'disabled' : '' }} class="px-3.5 py-1.5 rounded-lg bg-[#004ac6] disabled:bg-slate-300 text-white font-semibold">Simpan</button>
                </form>
                <form action="{{ route('admin.jasa.destroy', $j->id_jasa) }}" method="POST" onsubmit="return confirm('Hapus jasa ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" {{ ($isBuka || $j->pesanan_count > 0) ? 'disabled' : '' }} class="px-3 py-1.5 rounded-lg bg-red-50 disabled:opacity-40 text-red-700 font-semibold">Hapus</button>
                </form>
                    </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
