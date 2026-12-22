@extends('layouts.app')

@section('title', 'Gotchu - Jasa Suruh Cepat, Amanah & Tarif Flat')

@section('content')
<section class="bg-gradient-to-b from-[#f2f3ff] via-white to-[#faf8ff] py-12 sm:py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
        <div class="lg:col-span-7 space-y-5">
            <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-[#dae2fd] text-[#004ac6] text-xs font-bold">
                <i data-lucide="clock" class="w-3.5 h-3.5"></i>
                Jam Operasional: {{ \App\Support\GotchuHelper::jamOperasionalLabel() }}
            </span>
            <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight leading-tight text-[#131b2e]">
                Serahkan Urusanmu pada <span class="text-[#004ac6]">GOTCHU</span> — Cepat, Rapi &amp; Tarif Flat.
            </h1>
            <p class="text-slate-600 text-sm sm:text-base max-w-xl leading-relaxed">
                Platform jasa suruh harian untuk joki tugas, jaga hewan, bersih rumah, hingga angkat &amp; antar barang. Satu kategori satu tarif flat pasti, tanpa biaya tersembunyi.
            </p>
            <div class="flex flex-wrap items-center gap-3 pt-1">
                <a href="{{ Auth::check() && Auth::user()->isPengguna() ? route('pengguna.pesanan.create') : route('login') }}"
                   class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-[#004ac6] hover:bg-[#1d4ed8] text-white font-semibold text-sm shadow-sm">
                    <i data-lucide="zap" class="w-4 h-4"></i>
                    <span>Pesan Jasa Sekarang</span>
                </a>
                <a href="{{ route('katalog') }}"
                   class="inline-flex items-center gap-2 px-5 py-3 rounded-xl bg-white hover:bg-slate-50 border border-slate-200 text-slate-700 font-semibold text-sm">
                    <i data-lucide="grid-2x2" class="w-4 h-4"></i>
                    <span>Lihat Katalog Jasa</span>
                </a>
            </div>
            <div class="grid grid-cols-3 gap-3 max-w-md pt-4">
                <div class="bg-white rounded-xl p-3 border border-slate-200/70">
                    <div class="font-heading text-xl font-extrabold text-[#004ac6]">{{ $daftarJasa->count() }}</div>
                    <div class="text-[11px] text-slate-500">Kategori Jasa</div>
                </div>
                <div class="bg-white rounded-xl p-3 border border-slate-200/70">
                    <div class="font-heading text-xl font-extrabold text-[#006058]">{{ $totalMitra }}</div>
                    <div class="text-[11px] text-slate-500">Mitra Aktif</div>
                </div>
                <div class="bg-white rounded-xl p-3 border border-slate-200/70">
                    <div class="font-heading text-xl font-extrabold text-slate-900">{{ $totalSelesai }}</div>
                    <div class="text-[11px] text-slate-500">Pesanan Selesai</div>
                </div>
            </div>
        </div>
        <div class="lg:col-span-5 flex justify-center">
            <img src="{{ asset('images/hero-gotchu.jpeg') }}" alt="Pilihan layanan Gotchu: home clean, jaga hewan, tugas sekolah, dan antar barang" class="block w-full max-w-sm h-auto rounded-3xl shadow-md" fetchpriority="high">
        </div>
    </div>
</section>

<section class="py-12 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
    <div class="flex items-end justify-between mb-6 gap-4">
        <div>
            <h2 class="text-2xl font-extrabold text-[#131b2e]">Kategori Jasa &amp; Tarif Flat</h2>
            <p class="text-sm text-slate-500">1 kategori = 1 tarif flat pasti. Cukup isi detail kebutuhan Anda pada form pemesanan.</p>
        </div>
        <a href="{{ route('katalog') }}" class="text-sm font-semibold text-[#004ac6] hover:underline shrink-0">Lihat Semua &rarr;</a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        @foreach($daftarJasa as $jasa)
            <div class="bg-white rounded-2xl border border-slate-200/80 overflow-hidden shadow-xs hover:shadow-md transition-shadow flex flex-col">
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
                        <p class="text-xs text-slate-500 mt-1 line-clamp-3">{{ $jasa->deskripsi }}</p>
                    </div>
                    <div class="pt-4 mt-4 border-t border-slate-100 flex items-center justify-between gap-2">
                        <div>
                            <span class="text-[10px] text-slate-400 block">Tarif Flat</span>
                            <span class="font-heading text-base font-extrabold text-[#004ac6]">Rp{{ number_format($jasa->harga_dasar, 0, ',', '.') }}</span>
                        </div>
                        <a href="{{ Auth::check() && Auth::user()->isPengguna() ? route('pengguna.pesanan.create', ['id_jasa' => $jasa->id_jasa]) : route('login') }}"
                           class="px-3 py-1.5 rounded-lg bg-[#004ac6] hover:bg-[#1d4ed8] text-white text-xs font-semibold">
                            Pesan
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>

<section class="py-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8" id="faq">
    <h2 class="text-2xl font-extrabold text-center text-[#131b2e] mb-6">Pertanyaan Umum (FAQ)</h2>
    <div class="space-y-3 text-sm">
        <details class="bg-white rounded-xl border border-slate-200 p-4">
            <summary class="font-semibold cursor-pointer">Kapan jam operasional Gotchu?</summary>
            <p class="text-xs text-slate-600 mt-2">Pemesanan dan pengerjaan aktif setiap hari pukul <strong>{{ \App\Support\GotchuHelper::jamOperasionalLabel() }}</strong>.</p>
        </details>
        <details class="bg-white rounded-xl border border-slate-200 p-4">
            <summary class="font-semibold cursor-pointer">Metode pembayaran apa yang tersedia?</summary>
            <p class="text-xs text-slate-600 mt-2">Tersedia <strong>QRIS</strong> (upload bukti bayar untuk diverifikasi Admin sebelum masuk ke bursa mitra) dan <strong>Tunai</strong> (langsung masuk bursa, bukti terima tunai diunggah mitra).</p>
        </details>
        <details class="bg-white rounded-xl border border-slate-200 p-4">
            <summary class="font-semibold cursor-pointer">Bagaimana jika saya ingin komplain atau bertanya?</summary>
            <p class="text-xs text-slate-600 mt-2">Hubungi Customer Service melalui WhatsApp di <a class="text-[#004ac6] font-semibold hover:underline" href="{{ \App\Support\GotchuHelper::csWaLink('Halo CS Gotchu') }}" target="_blank">{{ config('gotchu.cs_whatsapp') }}</a> atau email <a class="text-[#004ac6] font-semibold hover:underline" href="mailto:{{ config('gotchu.email') }}">{{ config('gotchu.email') }}</a>.</p>
        </details>
    </div>
</section>
@endsection
