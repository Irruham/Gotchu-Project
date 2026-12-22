@extends('layouts.app')

@section('title', 'Buat Pesanan Jasa - Gotchu')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-2xl font-extrabold text-[#131b2e] mb-1">Buat Pesanan Jasa Baru</h1>
    <p class="text-sm text-slate-500 mb-6">Pilih 1 kategori jasa (tarif flat) lalu lengkapi detail tugas, lokasi, dan jadwal pelaksanaan Anda.</p>

    @if(!$isBuka)
        <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 text-sm mb-6">
            Pemesanan hanya dibuka pada jam operasional <strong>{{ \App\Support\GotchuHelper::jamOperasionalLabel() }}</strong>.
        </div>
    @endif

    @if(!$user->isTerverifikasi())
        <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-800 text-sm mb-6">
            Akun Anda belum terverifikasi oleh Admin (status: <strong>{{ $user->status_verifikasi }}</strong>).
        </div>
    @endif

    <form action="{{ route('pengguna.pesanan.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        @csrf
        <div class="lg:col-span-2 space-y-5">
            <!-- 1. Pilih Kategori Jasa -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
                <h2 class="text-base font-bold text-[#131b2e]">1. Pilih Kategori Jasa</h2>
                <p class="text-xs text-slate-500 mt-0.5 mb-4">Satu kategori jasa memiliki satu tarif flat pasti tanpa biaya tersembunyi.</p>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    @foreach($daftarJasa as $j)
                        <label class="cursor-pointer">
                            <input type="radio" name="id_jasa" value="{{ $j->id_jasa }}" data-harga="{{ $j->harga_dasar }}" data-nama="{{ $j->nama_jasa }}"
                                   class="peer sr-only" onchange="updateSummary()"
                                   {{ (old('id_jasa', $selectedId) == $j->id_jasa) || ($loop->first && !$selectedId) ? 'checked' : '' }}>
                            <div class="p-3.5 rounded-xl border border-slate-200 peer-checked:border-[#004ac6] peer-checked:bg-[#f2f3ff] transition-all">
                                <div class="text-sm font-bold text-slate-900">{{ $j->nama_jasa }}</div>
                                <div class="text-xs text-[#004ac6] font-extrabold mt-0.5">Rp{{ number_format($j->harga_dasar, 0, ',', '.') }}</div>
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>

            <!-- 2. Detail Tugas (Terpisah dari Lokasi) -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
                <div>
                    <h2 class="text-base font-bold text-[#131b2e]">2. Detail Tugas</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Jelaskan secara spesifik agar mitra dapat mempersiapkan diri dengan tepat.</p>
                </div>

                <div>
                    <label for="judul_tugas" class="block text-xs font-semibold text-slate-700 mb-1.5">Judul Tugas</label>
                    <input type="text" name="judul_tugas" id="judul_tugas" required value="{{ old('judul_tugas') }}"
                           placeholder="Contoh: Ambil dokumen di kantor kelurahan & antar ke rumah"
                           class="w-full px-3.5 py-2.5 text-sm bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#004ac6]/20 focus:border-[#004ac6]">
                </div>

                <div>
                    <label for="deskripsi_tugas" class="block text-xs font-semibold text-slate-700 mb-1.5">Deskripsi Lengkap Tugas</label>
                    <textarea name="deskripsi_tugas" id="deskripsi_tugas" rows="4" required
                              placeholder="Tuliskan langkah-langkah, barang yang perlu dibawa, atau instruksi khusus lainnya..."
                              class="w-full px-3.5 py-2.5 text-sm bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#004ac6]/20 focus:border-[#004ac6]">{{ old('deskripsi_tugas') }}</textarea>
                </div>
            </div>

            <!-- 3. Lokasi & Jadwal Pelaksanaan -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
                <div>
                    <h2 class="text-base font-bold text-[#131b2e]">3. Lokasi &amp; Jadwal Pelaksanaan</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Tentukan titik lokasi penjemputan/pelaksanaan dan waktu yang diinginkan.</p>
                </div>

                <div>
                    <label for="lokasi" class="block text-xs font-semibold text-slate-700 mb-1.5">Lokasi Penjemputan / Pelaksanaan</label>
                    <div class="relative">
                        <i data-lucide="map-pin" class="w-4 h-4 text-[#004ac6] absolute left-3.5 top-3"></i>
                        <input type="text" name="lokasi" id="lokasi" required value="{{ old('lokasi', $user->alamat) }}"
                               placeholder="Contoh: Jl. Sudirman Kav. 52, Jakarta Selatan"
                               class="w-full pl-10 pr-3.5 py-2.5 text-sm bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#004ac6]/20 focus:border-[#004ac6]">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Jadwal Waktu</label>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <label class="cursor-pointer">
                            <input type="radio" name="jadwal_tipe" value="sekarang" class="peer sr-only"
                                   {{ old('jadwal_tipe', 'sekarang') === 'sekarang' ? 'checked' : '' }} onchange="toggleJadwal()">
                            <div class="p-3.5 rounded-xl border border-slate-200 peer-checked:border-[#004ac6] peer-checked:bg-[#f2f3ff] transition-all flex items-center gap-3">
                                <i data-lucide="zap" class="w-4 h-4 text-[#004ac6] shrink-0"></i>
                                <div>
                                    <div class="text-sm font-bold text-slate-900">Sekarang Juga</div>
                                    <div class="text-[11px] text-slate-500">Mitra langsung meluncur</div>
                                </div>
                            </div>
                        </label>
                        <label class="cursor-pointer">
                            <input type="radio" name="jadwal_tipe" value="terjadwal" class="peer sr-only"
                                   {{ old('jadwal_tipe') === 'terjadwal' ? 'checked' : '' }} onchange="toggleJadwal()">
                            <div class="p-3.5 rounded-xl border border-slate-200 peer-checked:border-[#004ac6] peer-checked:bg-[#f2f3ff] transition-all flex items-center gap-3">
                                <i data-lucide="calendar" class="w-4 h-4 text-[#004ac6] shrink-0"></i>
                                <div>
                                    <div class="text-sm font-bold text-slate-900">Terjadwal</div>
                                    <div class="text-[11px] text-slate-500">Pilih tanggal &amp; jam</div>
                                </div>
                            </div>
                        </label>
                    </div>
                </div>

                <div id="jadwal-picker-box" class="{{ old('jadwal_tipe') === 'terjadwal' ? '' : 'hidden' }}">
                    <label for="jadwal_pesanan" class="block text-xs font-semibold text-slate-700 mb-1.5">Tanggal &amp; Jam Pelaksanaan</label>
                    <input type="datetime-local" name="jadwal_pesanan" id="jadwal_pesanan"
                           value="{{ old('jadwal_pesanan', now()->format('Y-m-d\TH:i')) }}"
                           class="w-full px-3.5 py-2.5 text-sm bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#004ac6]/20 focus:border-[#004ac6]">
                </div>

                <div>
                    <label for="catatan_tambahan" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        Catatan Tambahan untuk Mitra <span class="font-normal text-slate-400">(Opsional)</span>
                    </label>
                    <input type="text" name="catatan_tambahan" id="catatan_tambahan" value="{{ old('catatan_tambahan') }}"
                           placeholder="Contoh: Hubungi via WhatsApp jika sudah sampai di lobi utama"
                           class="w-full px-3.5 py-2.5 text-sm bg-white border border-slate-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-[#004ac6]/20 focus:border-[#004ac6]">
                </div>
            </div>

            <!-- 4. Metode Pembayaran -->
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-4">
                <div>
                    <h2 class="text-base font-bold text-[#131b2e]">4. Metode Pembayaran</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Pilih metode pembayaran yang paling nyaman untuk Anda.</p>
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <label class="cursor-pointer">
                        <input type="radio" name="metode_bayar" value="qris" class="peer sr-only" checked onchange="toggleQris()">
                        <div class="p-3 rounded-xl border border-slate-200 peer-checked:border-[#004ac6] peer-checked:bg-[#f2f3ff] text-center">
                            <span class="font-bold text-sm block">QRIS</span>
                            <span class="text-[11px] text-slate-500">Diverifikasi Admin dulu</span>
                        </div>
                    </label>
                    <label class="cursor-pointer">
                        <input type="radio" name="metode_bayar" value="tunai" class="peer sr-only" onchange="toggleQris()">
                        <div class="p-3 rounded-xl border border-slate-200 peer-checked:border-[#004ac6] peer-checked:bg-[#f2f3ff] text-center">
                            <span class="font-bold text-sm block">Tunai</span>
                            <span class="text-[11px] text-slate-500">Langsung ke bursa mitra</span>
                        </div>
                    </label>
                </div>

                <div id="qris-upload-box">
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Upload Bukti Bayar QRIS (opsional saat buat, bisa menyusul)</label>
                    <input type="file" name="bukti_bayar_pengguna" accept="image/jpeg,image/png,image/webp"
                           class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:bg-[#dae2fd] file:text-[#004ac6] file:font-semibold">
                </div>
            </div>
        </div>

        <!-- Ringkasan Biaya -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-2xl border border-slate-200 p-6 sticky top-20 space-y-4 shadow-xs">
                <h2 class="text-base font-bold text-slate-900">Ringkasan Biaya</h2>
                <div class="text-xs space-y-2 text-slate-600">
                    <div class="flex justify-between gap-2"><span>Kategori</span><strong id="sum-nama" class="text-slate-900 text-right">-</strong></div>
                    <div class="flex justify-between"><span>Tarif Flat</span><strong id="sum-harga" class="text-slate-900">Rp0</strong></div>
                </div>
                <div class="pt-3 border-t border-slate-100 flex justify-between items-baseline">
                    <span class="text-xs font-semibold text-slate-500">Estimasi Biaya</span>
                    <span id="sum-total" class="font-heading text-xl font-extrabold text-[#004ac6]">Rp0</span>
                </div>
                <button type="submit" {{ (!$isBuka || !$user->isTerverifikasi()) ? 'disabled' : '' }}
                        class="w-full py-3 rounded-xl bg-[#004ac6] hover:bg-[#1d4ed8] disabled:bg-slate-300 disabled:cursor-not-allowed text-white text-sm font-bold">
                    Konfirmasi Pesanan
                </button>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    function updateSummary() {
        const el = document.querySelector('input[name="id_jasa"]:checked');
        if (!el) return;
        const harga = Number(el.dataset.harga || 0);
        const fmt = 'Rp' + harga.toLocaleString('id-ID');
        document.getElementById('sum-nama').textContent = el.dataset.nama;
        document.getElementById('sum-harga').textContent = fmt;
        document.getElementById('sum-total').textContent = fmt;
    }
    function toggleJadwal() {
        const tipe = document.querySelector('input[name="jadwal_tipe"]:checked')?.value;
        const box = document.getElementById('jadwal-picker-box');
        const input = document.getElementById('jadwal_pesanan');
        const isTerjadwal = tipe === 'terjadwal';
        box.classList.toggle('hidden', !isTerjadwal);
        input.required = isTerjadwal;
    }
    function toggleQris() {
        const m = document.querySelector('input[name="metode_bayar"]:checked')?.value;
        document.getElementById('qris-upload-box').classList.toggle('hidden', m !== 'qris');
    }
    updateSummary();
    toggleJadwal();
    toggleQris();
</script>
@endpush
