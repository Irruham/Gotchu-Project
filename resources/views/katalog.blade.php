@extends('layouts.app')

@section('title', 'Katalog Jasa & Tarif Flat - Gotchu')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-8">
        <div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-[#131b2e]">Katalog Jasa Gotchu</h1>
            <p class="text-sm text-slate-500 mt-1">Pilih 1 kategori jasa tarif flat, lalu deskripsikan kebutuhan Anda pada formulir pemesanan.</p>
        </div>
        <form action="{{ route('katalog') }}" method="GET" class="flex gap-2 w-full md:w-80">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari kategori jasa..."
                   class="flex-1 px-3.5 py-2 text-sm bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#004ac6]/20 focus:border-[#004ac6]">
            <button type="submit" class="px-4 py-2 rounded-xl bg-[#004ac6] text-white text-sm font-semibold">Cari</button>
        </form>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        @forelse($daftarJasa as $jasa)
            <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs flex flex-col">
                @if($jasa->ilustrasi_foto)
                    <img src="{{ asset($jasa->ilustrasi_foto) }}" alt="{{ $jasa->nama_jasa }}" class="w-full h-40 object-cover" loading="lazy">
                @else
                    <div class="w-full h-40 bg-[#eaedff] flex items-center justify-center text-[#004ac6]">
                        <i data-lucide="sparkles" class="w-10 h-10"></i>
                    </div>
                @endif
                <div class="p-4 flex-1 flex flex-col justify-between">
                    <div>
                        <span class="text-[11px] font-semibold text-[#006058] bg-emerald-50 px-2 py-0.5 rounded-full">{{ $jasa->tipe_jasa }}</span>
                        <h3 class="text-base font-bold text-slate-900 mt-2">{{ $jasa->nama_jasa }}</h3>
                        <p class="text-xs text-slate-500 mt-1">{{ $jasa->deskripsi }}</p>
                    </div>
                    <div class="pt-4 mt-4 border-t border-slate-100 flex items-center justify-between">
                        <span class="font-heading text-base font-extrabold text-[#004ac6]">Rp{{ number_format($jasa->harga_dasar, 0, ',', '.') }}</span>
                        <a href="{{ Auth::check() && Auth::user()->isPengguna() ? route('pengguna.pesanan.create', ['id_jasa' => $jasa->id_jasa]) : route('login') }}"
                           class="px-3 py-1.5 rounded-lg bg-[#004ac6] hover:bg-[#1d4ed8] text-white text-xs font-semibold">
                            Pesan
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-span-full bg-white rounded-2xl border border-slate-200 p-10 text-center text-sm text-slate-500">
                Tidak ada kategori jasa yang cocok dengan pencarian Anda.
            </div>
        @endforelse
    </div>
</div>
@endsection
