<!DOCTYPE html>
<html lang="id" class="h-full bg-[#faf8ff]">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('meta_description', 'Gotchu - Platform jasa suruh modern, cepat, dan terpercaya dengan tarif flat transparan. Jam operasional 08.00 - 16.00 WIB.')">
    <title>@yield('title', 'Gotchu - Solusi Jasa Suruh Cepat & Terpercaya')</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Inter', sans-serif; color: #131b2e; }
        h1, h2, h3, h4, .font-heading { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="min-h-full flex flex-col antialiased">
    @php
        $navIsBuka = \App\Support\GotchuHelper::isJamOperasional();
        $navJamLabel = \App\Support\GotchuHelper::jamOperasionalLabel();
    @endphp

    <header id="site-header" class="sticky top-0 z-40 bg-white/95 backdrop-blur border-b border-slate-200/80 shadow-xs transition-transform duration-300 ease-in-out will-change-transform">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 gap-4">
                <div class="flex items-center gap-6">
                    <a href="{{ Auth::check() ? (Auth::user()->isAdmin() ? route('admin.dashboard') : (Auth::user()->isPenyediaJasa() ? route('mitra.dashboard') : route('pengguna.beranda'))) : route('home') }}" class="flex items-center gap-2.5 shrink-0">
                        <img src="{{ asset('images/logo-gocthu-160x160.svg') }}" alt="Logo Gotchu" class="w-9 h-9 object-contain">
                        <div class="leading-tight">
                            <span class="font-heading text-lg font-extrabold text-[#004ac6] tracking-tight block">GOTCHU</span>
                            <span class="text-[10px] font-medium text-slate-500 hidden sm:block">Jasa Suruh Terpercaya</span>
                        </div>
                    </a>

                    <nav class="hidden md:flex items-center gap-4 text-sm font-medium text-slate-600">
                        @if(!Auth::check() || Auth::user()->isPengguna())
                            <a href="{{ route('home') }}" class="hover:text-[#004ac6] {{ request()->routeIs('home') ? 'text-[#004ac6] font-semibold' : '' }}">Beranda</a>
                            <a href="{{ route('katalog') }}" class="hover:text-[#004ac6] {{ request()->routeIs('katalog') ? 'text-[#004ac6] font-semibold' : '' }}">Katalog Jasa</a>
                        @endif
                        @auth
                            @if(Auth::user()->isPengguna())
                                <a href="{{ route('pengguna.beranda') }}" class="hover:text-[#004ac6] {{ request()->routeIs('pengguna.beranda') ? 'text-[#004ac6] font-semibold' : '' }}">Panel Saya</a>
                                <a href="{{ route('pengguna.pesanan.index') }}" class="hover:text-[#004ac6] {{ request()->routeIs('pengguna.pesanan.*') ? 'text-[#004ac6] font-semibold' : '' }}">Pesanan</a>
                                <a href="{{ route('pengguna.profil') }}" class="hover:text-[#004ac6] {{ request()->routeIs('pengguna.profil') ? 'text-[#004ac6] font-semibold' : '' }}">Profil</a>
                            @elseif(Auth::user()->isPenyediaJasa())
                                <a href="{{ route('mitra.dashboard') }}" class="hover:text-[#004ac6] {{ request()->routeIs('mitra.dashboard') ? 'text-[#004ac6] font-semibold' : '' }}">Dashboard</a>
                                <a href="{{ route('mitra.pesanan-masuk') }}" class="hover:text-[#004ac6] {{ request()->routeIs('mitra.pesanan-masuk') ? 'text-[#004ac6] font-semibold' : '' }}">Pesanan Masuk</a>
                                <a href="{{ route('mitra.tugas-aktif') }}" class="hover:text-[#004ac6] {{ request()->routeIs('mitra.tugas-aktif') ? 'text-[#004ac6] font-semibold' : '' }}">Tugas Aktif</a>
                                <a href="{{ route('mitra.riwayat') }}" class="hover:text-[#004ac6] {{ request()->routeIs('mitra.riwayat') ? 'text-[#004ac6] font-semibold' : '' }}">Riwayat</a>
                                <a href="{{ route('mitra.pendapatan') }}" class="hover:text-[#004ac6] {{ request()->routeIs('mitra.pendapatan') ? 'text-[#004ac6] font-semibold' : '' }}">Pendapatan</a>
                                <a href="{{ route('mitra.profil') }}" class="hover:text-[#004ac6] {{ request()->routeIs('mitra.profil') ? 'text-[#004ac6] font-semibold' : '' }}">Profil</a>
                            @elseif(Auth::user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="hover:text-[#004ac6] {{ request()->routeIs('admin.dashboard') ? 'text-[#004ac6] font-semibold' : '' }}">Dashboard</a>
                                <a href="{{ route('admin.pesanan.index') }}" class="hover:text-[#004ac6] {{ request()->routeIs('admin.pesanan.*') ? 'text-[#004ac6] font-semibold' : '' }}">Pesanan</a>
                                <a href="{{ route('admin.jasa.index') }}" class="hover:text-[#004ac6] {{ request()->routeIs('admin.jasa.*') ? 'text-[#004ac6] font-semibold' : '' }}">Jasa</a>
                                <a href="{{ route('admin.pengguna.index') }}" class="hover:text-[#004ac6] {{ request()->routeIs('admin.pengguna.*') ? 'text-[#004ac6] font-semibold' : '' }}">Pengguna</a>
                                <a href="{{ route('admin.ulasan.index') }}" class="hover:text-[#004ac6] {{ request()->routeIs('admin.ulasan.*') ? 'text-[#004ac6] font-semibold' : '' }}">Ulasan</a>
                            @endif
                        @endauth
                    </nav>
                </div>

                <div class="flex items-center gap-2.5">
                    <span class="hidden lg:inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-semibold {{ $navIsBuka ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                        <span class="w-2 h-2 rounded-full {{ $navIsBuka ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                        {{ $navIsBuka ? 'Buka' : 'Tutup' }} • {{ $navJamLabel }}
                    </span>

                    @guest
                        <a href="{{ route('login') }}" class="px-3 py-1.5 text-sm font-semibold text-slate-700 hover:text-[#004ac6]">Masuk</a>
                        <a href="{{ route('register') }}" class="px-3.5 py-2 text-sm font-semibold text-white bg-[#004ac6] hover:bg-[#1d4ed8] rounded-xl shadow-xs">Daftar</a>
                    @else
                        <div class="hidden sm:block text-right leading-tight">
                            <span class="text-xs font-bold text-slate-900 block">{{ Auth::user()->nama_lengkap }}</span>
                            <span class="text-[10px] font-semibold uppercase text-[#004ac6]">{{ str_replace('_', ' ', Auth::user()->role) }}</span>
                        </div>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" title="Keluar" class="p-2 text-slate-500 hover:text-red-600 hover:bg-red-50 rounded-xl transition-colors">
                                <i data-lucide="log-out" class="w-4 h-4"></i>
                            </button>
                        </form>
                    @endguest
                </div>
            </div>
        </div>
    </header>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full mt-4 space-y-2">
        @auth
            @if(Auth::user()->status_akun === 'peringatan' && Auth::user()->pesan_peringatan)
                <div class="flex items-start gap-2.5 p-3.5 rounded-xl bg-amber-50 border border-amber-300 text-amber-900 text-sm">
                    <i data-lucide="alert-triangle" class="w-5 h-5 text-amber-600 shrink-0 mt-0.5"></i>
                    <div><strong>Peringatan Admin:</strong> {{ Auth::user()->pesan_peringatan }}</div>
                </div>
            @endif
        @endauth

        @if(session('success'))
            <div class="flex items-center gap-2.5 p-3.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm">
                <i data-lucide="check-circle-2" class="w-4 h-4 text-emerald-600 shrink-0"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="flex items-center gap-2.5 p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm">
                <i data-lucide="alert-circle" class="w-4 h-4 text-red-600 shrink-0"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if(isset($errors) && $errors->any())
            <div class="p-3.5 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm">
                <div class="font-semibold mb-1">Periksa kembali input Anda:</div>
                <ul class="list-disc list-inside text-xs space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>

    <main class="flex-1">
        @yield('content')
    </main>

    <footer class="bg-white border-t border-slate-200/80 mt-14 py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8 text-sm">
                <div class="md:col-span-2 space-y-3">
                    <div class="flex items-center gap-2.5">
                        <img src="{{ asset('images/logo-gocthu-160x160.svg') }}" alt="Logo Gotchu" class="w-8 h-8 object-contain" loading="lazy">
                        <span class="font-heading font-extrabold text-[#004ac6] text-lg">GOTCHU</span>
                    </div>
                    <p class="text-slate-500 text-xs max-w-md">Platform jasa suruh harian cepat, modern, dan terpercaya dengan tarif flat transparan. Jam operasional layanan: <strong>{{ $navJamLabel }}</strong>.</p>
                </div>
                <div class="space-y-2 text-xs">
                    <h4 class="font-bold text-slate-900">Kontak & Aduan</h4>
                    <a href="{{ \App\Support\GotchuHelper::csWaLink('Halo CS Gotchu, saya butuh bantuan.') }}" target="_blank" class="flex items-center gap-1.5 text-slate-600 hover:text-[#004ac6]">
                        <i data-lucide="message-circle" class="w-4 h-4 text-emerald-600"></i>
                        <span>WA: {{ config('gotchu.cs_whatsapp') }}</span>
                    </a>
                    <a href="mailto:{{ config('gotchu.email') }}" class="flex items-center gap-1.5 text-slate-600 hover:text-[#004ac6]">
                        <i data-lucide="mail" class="w-4 h-4 text-[#004ac6]"></i>
                        <span>{{ config('gotchu.email') }}</span>
                    </a>
                    <a href="{{ config('gotchu.instagram') }}" target="_blank" class="flex items-center gap-1.5 text-slate-600 hover:text-[#004ac6]">
                        <i data-lucide="instagram" class="w-4 h-4 text-pink-600"></i>
                        <span>{{ config('gotchu.instagram_handle') }}</span>
                    </a>
                </div>
                <div class="space-y-2 text-xs">
                    <h4 class="font-bold text-slate-900">Navigasi</h4>
                    <div class="flex flex-col gap-1.5 text-slate-600">
                        <a href="{{ route('home') }}" class="hover:text-[#004ac6]">Beranda</a>
                        <a href="{{ route('katalog') }}" class="hover:text-[#004ac6]">Katalog Jasa</a>
                        <a href="{{ route('login') }}" class="hover:text-[#004ac6]">Masuk</a>
                        <a href="{{ route('register') }}" class="hover:text-[#004ac6]">Daftar Pengguna</a>
                    </div>
                </div>
            </div>
            <div class="border-t border-slate-100 mt-8 pt-6 text-center text-xs text-slate-400">
                &copy; {{ date('Y') }} GOTCHU. Seluruh hak cipta dilindungi.
            </div>
        </div>
    </footer>

    <script>
        if (window.lucide) lucide.createIcons();

        (function () {
            const header = document.getElementById('site-header');
            if (!header) return;

            let lastScrollY = window.scrollY;
            let ticking = false;
            const stickyThreshold = 120; // Tetap menempel pada gulir kecil awal
            const delta = 8;             // Hindari kedip pada scroll sangat tipis

            function updateHeader() {
                const currentY = window.scrollY;

                if (currentY <= stickyThreshold) {
                    header.classList.remove('-translate-y-full');
                } else if (currentY > lastScrollY + delta) {
                    header.classList.add('-translate-y-full');
                } else if (currentY < lastScrollY - delta) {
                    header.classList.remove('-translate-y-full');
                }

                lastScrollY = currentY <= 0 ? 0 : currentY;
                ticking = false;
            }

            window.addEventListener('scroll', () => {
                if (!ticking) {
                    window.requestAnimationFrame(updateHeader);
                    ticking = true;
                }
            }, { passive: true });
        })();
    </script>
    @stack('scripts')
</body>
</html>
