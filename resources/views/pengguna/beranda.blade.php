@extends('layouts.app')

@section('title', 'Panel Pengguna - Gotchu')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-[#131b2e]">Halo, {{ $user->nama_lengkap }}!</h1>
            <p class="text-sm text-slate-500">
                Status verifikasi:
                <span class="font-semibold {{ $user->isTerverifikasi() ? 'text-emerald-600' : 'text-amber-600' }}">
                    {{ ucfirst($user->status_verifikasi) }}
                </span>
            </p>
        </div>
        <a href="{{ route('pengguna.pesanan.create') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-[#004ac6] hover:bg-[#1d4ed8] text-white text-sm font-semibold self-start">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Buat Pesanan Baru</span>
        </a>
    </div>

    @if(!$user->isTerverifikasi())
        <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-sm">
            Akun Anda berstatus <strong>{{ $user->status_verifikasi }}</strong>. Anda dapat memesan jasa setelah Admin memverifikasi akun Anda.
        </div>
    @endif

    @if(!$isBuka)
        <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-sm">
            Di luar jam operasional (<strong>{{ \App\Support\GotchuHelper::jamOperasionalLabel() }}</strong>). Pemesanan baru sementara terkunci hingga jam buka berikutnya.
        </div>
    @endif

    @if($pesananAktif->isNotEmpty())
        <div class="bg-white rounded-2xl border border-slate-200 p-5 space-y-3">
            <h2 class="text-base font-bold text-slate-900">Pesanan Aktif Anda ({{ $pesananAktif->count() }})</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                @foreach($pesananAktif as $p)
                    <a href="{{ route('pengguna.pesanan.show', $p->kode_pesanan) }}" class="p-4 rounded-xl border border-slate-200 hover:border-[#004ac6] transition-colors flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <span class="font-mono text-[11px] font-bold text-[#004ac6]">{{ $p->kode_pesanan }}</span>
                            <div class="font-bold text-sm text-slate-900 truncate">{{ $p->jasa->nama_jasa ?? '-' }}</div>
                            <div class="text-xs text-slate-500">Status: <strong>{{ str_replace('_', ' ', $p->status_pesanan) }}</strong></div>
                        </div>
                        <span class="font-heading font-bold text-sm text-[#004ac6] shrink-0">Rp{{ number_format($p->estimasi_biaya, 0, ',', '.') }}</span>
                    </a>
                @endforeach
            </div>
        </div>
    @endif

    <div>
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-4">
            <h2 class="text-lg font-extrabold text-slate-900">Pilih Kategori Jasa (Tarif Flat)</h2>
            <form method="GET" action="{{ route('pengguna.beranda') }}" class="flex gap-2">
                <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari jasa..." class="px-3 py-1.5 text-sm bg-white border border-slate-200 rounded-xl">
                <button type="submit" class="px-3.5 py-1.5 rounded-xl bg-[#004ac6] text-white text-xs font-semibold">Cari</button>
            </form>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
            @foreach($daftarJasa as $jasa)
                <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs flex flex-col">
                    @if($jasa->ilustrasi_foto)
                        <img src="{{ asset($jasa->ilustrasi_foto) }}" alt="{{ $jasa->nama_jasa }}" class="w-full h-36 object-cover" loading="lazy">
                    @endif
                    <div class="p-4 flex-1 flex flex-col justify-between">
                        <div>
                            <span class="text-[10px] font-semibold text-[#006058] bg-emerald-50 px-2 py-0.5 rounded-full">{{ $jasa->tipe_jasa }}</span>
                            <h3 class="text-sm font-bold text-slate-900 mt-1.5">{{ $jasa->nama_jasa }}</h3>
                            <p class="text-xs text-slate-500 mt-1 line-clamp-2">{{ $jasa->deskripsi }}</p>
                        </div>
                        <div class="pt-3 mt-3 border-t border-slate-100 flex items-center justify-between">
                            <span class="font-heading font-extrabold text-[#004ac6]">Rp{{ number_format($jasa->harga_dasar, 0, ',', '.') }}</span>
                            <a href="{{ route('pengguna.pesanan.create', ['id_jasa' => $jasa->id_jasa]) }}" class="px-3 py-1.5 rounded-lg bg-[#004ac6] text-white text-xs font-semibold">Pesan</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection
