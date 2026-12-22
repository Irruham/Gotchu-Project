@extends('layouts.app')

@section('title', 'Masuk / Daftar - Gotchu')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
        <!-- Branding -->
        <section class="lg:col-span-5 bg-[#eaedff] rounded-3xl p-7 flex flex-col justify-between">
            <div>
                <div class="flex items-center gap-3 mb-6">
                    <img src="{{ asset('images/logo-gocthu-160x160.svg') }}" alt="Logo Gotchu" class="w-12 h-12 object-contain">
                    <div>
                        <span class="font-heading text-xl font-extrabold text-[#004ac6] block">GOTCHU</span>
                        <span class="text-xs text-slate-600">Jasa Suruh Modern &amp; Amanah</span>
                    </div>
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-[#131b2e] leading-tight">
                    Urus Segala Hal, <span class="text-[#004ac6]">Tepat Waktu &amp; Rapi.</span>
                </h1>
                <p class="text-xs text-slate-600 mt-3 leading-relaxed">
                    Satu pintu akses untuk <strong>Pengguna</strong>, <strong>Mitra Penyedia Jasa</strong>, dan <strong>Admin</strong>. Jam operasional: {{ \App\Support\GotchuHelper::jamOperasionalLabel() }}.
                </p>
            </div>

        </section>

        <!-- Auth Form -->
        <section class="lg:col-span-7 bg-white rounded-3xl p-7 border border-slate-200/80 shadow-sm">
            <!-- Tabs -->
            <div class="grid grid-cols-3 gap-2 p-1 bg-slate-100 rounded-2xl mb-6 text-xs font-semibold">
                <button type="button" id="tab-pengguna" onclick="switchRole('pengguna')" class="py-2 rounded-xl transition-all">Pengguna</button>
                <button type="button" id="tab-penyedia_jasa" onclick="switchRole('penyedia_jasa')" class="py-2 rounded-xl transition-all">Mitra Jasa</button>
                <button type="button" id="tab-admin" onclick="switchRole('admin')" class="py-2 rounded-xl transition-all">Admin</button>
            </div>

            <!-- Sub-tab khusus Pengguna -->
            <div id="user-subtabs" class="flex gap-2 mb-5 {{ $activeRole === 'pengguna' ? '' : 'hidden' }}">
                <button type="button" id="sub-login" onclick="switchMode('login')" class="px-4 py-1.5 rounded-full text-xs font-semibold">Masuk Akun</button>
                <button type="button" id="sub-register" onclick="switchMode('register')" class="px-4 py-1.5 rounded-full text-xs font-semibold">Daftar Akun Baru</button>
            </div>

            <!-- Form Login (semua 3 role cukup Email + Password) -->
            <form id="form-login" action="{{ route('login') }}" method="POST" class="space-y-4">
                @csrf
                <div class="text-xs text-slate-500" id="login-hint">Masuk dengan email dan password terdaftar.</div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Email</label>
                    <input type="email" name="email" id="login-email" required value="{{ old('email') }}"
                           class="w-full px-3.5 py-2.5 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#004ac6]/20 focus:border-[#004ac6]"
                           placeholder="nama@email.com">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Password</label>
                    <div class="relative">
                        <input type="password" name="password" id="login-password" required
                               class="w-full px-3.5 py-2.5 pr-10 text-sm bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-[#004ac6]/20 focus:border-[#004ac6]"
                               placeholder="Masukkan password">
                        <button type="button" onclick="togglePass('login-password')" class="absolute right-3 top-2.5 text-slate-400">
                            <i data-lucide="eye" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>
                <button type="submit" id="login-submit" class="w-full py-3 rounded-xl bg-[#004ac6] hover:bg-[#1d4ed8] text-white text-sm font-bold shadow-xs">
                    Masuk Sekarang
                </button>
            </form>

            <!-- Form Register (Khusus role pengguna + wajib foto_verifikasi) -->
            <form id="form-register" action="{{ route('register') }}" method="POST" enctype="multipart/form-data" class="space-y-3.5 hidden">
                @csrf
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" required value="{{ old('nama_lengkap') }}"
                               class="w-full px-3.5 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Email</label>
                        <input type="email" name="email" required value="{{ old('email') }}"
                               class="w-full px-3.5 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">No. HP / WhatsApp</label>
                    <input type="text" name="no_hp" required value="{{ old('no_hp') }}" placeholder="08xxxxxxxxxx"
                           class="w-full px-3.5 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Alamat Lengkap</label>
                    <textarea name="alamat" rows="2" required class="w-full px-3.5 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl">{{ old('alamat') }}</textarea>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Foto Verifikasi Akun (jpg/png/webp, maks 2MB)</label>
                    <input type="file" name="foto_verifikasi" accept="image/jpeg,image/png,image/webp" required
                           class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-[#dae2fd] file:text-[#004ac6] file:font-semibold">
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Password (min 8 karakter)</label>
                        <input type="password" name="password" required
                               class="w-full px-3.5 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" required
                               class="w-full px-3.5 py-2 text-sm bg-slate-50 border border-slate-200 rounded-xl">
                    </div>
                </div>
                <button type="submit" class="w-full py-3 rounded-xl bg-[#004ac6] hover:bg-[#1d4ed8] text-white text-sm font-bold">
                    Daftar Akun Pengguna
                </button>
            </form>
        </section>
    </div>
</div>
@endsection

@push('scripts')
<script>
    let currentRole = @json($activeRole);
    let currentMode = @json($mode);

    function switchRole(role) {
        currentRole = role;
        ['pengguna', 'penyedia_jasa', 'admin'].forEach(r => {
            const btn = document.getElementById('tab-' + r);
            btn.className = 'py-2 rounded-xl transition-all ' + (r === role ? 'bg-white text-[#004ac6] shadow-xs' : 'text-slate-600');
        });
        const subtabs = document.getElementById('user-subtabs');
        const hint = document.getElementById('login-hint');
        if (role === 'pengguna') {
            subtabs.classList.remove('hidden');
            hint.textContent = 'Masuk sebagai Pengguna untuk memesan jasa dan melacak pesanan.';
            switchMode(currentMode);
        } else {
            subtabs.classList.add('hidden');
            switchMode('login');
            hint.textContent = role === 'penyedia_jasa'
                ? 'Akun Mitra dibuat oleh Admin. Masuk dengan email dan password yang diberikan.'
                : 'Portal khusus Administrator Gotchu.';
        }
    }

    function switchMode(mode) {
        currentMode = mode;
        const isReg = mode === 'register' && currentRole === 'pengguna';
        document.getElementById('form-login').classList.toggle('hidden', isReg);
        document.getElementById('form-register').classList.toggle('hidden', !isReg);
        document.getElementById('sub-login').className = 'px-4 py-1.5 rounded-full text-xs font-semibold ' + (!isReg ? 'bg-[#004ac6] text-white' : 'bg-slate-100 text-slate-600');
        document.getElementById('sub-register').className = 'px-4 py-1.5 rounded-full text-xs font-semibold ' + (isReg ? 'bg-[#004ac6] text-white' : 'bg-slate-100 text-slate-600');
    }

    function togglePass(id) {
        const el = document.getElementById(id);
        el.type = el.type === 'password' ? 'text' : 'password';
    }

    switchRole(currentRole);
    switchMode(currentMode);
</script>
@endpush
