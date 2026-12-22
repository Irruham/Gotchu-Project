@extends('layouts.app')

@section('title', 'Detail Pesanan ' . $pesanan->kode_pesanan . ' - Gotchu')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <a href="{{ route('pengguna.pesanan.index') }}" class="text-xs font-semibold text-slate-500 hover:text-[#004ac6]">&larr; Kembali ke Riwayat</a>
            <h1 class="text-2xl font-extrabold text-[#131b2e] mt-1">{{ $pesanan->jasa->nama_jasa ?? '-' }}</h1>
            <p class="text-xs text-slate-500">Kode: <strong class="font-mono text-[#004ac6]">{{ $pesanan->kode_pesanan }}</strong> • Jadwal: {{ optional($pesanan->jadwal_pesanan)->format('d M Y H:i') }} WIB</p>
        </div>
        <div class="flex flex-wrap gap-2 text-xs font-bold uppercase">
            <span id="badge-status-pesanan" class="px-3 py-1 rounded-full bg-[#dae2fd] text-[#004ac6]">{{ str_replace('_', ' ', $pesanan->status_pesanan) }}</span>
            <span id="badge-status-bayar" class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700">Bayar: {{ $pesanan->status_bayar }}</span>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-5">
            <div class="bg-white rounded-2xl border border-slate-200 p-5 space-y-3">
                <h2 class="text-sm font-bold text-slate-900">Detail Kebutuhan &amp; Lokasi</h2>
                <p class="text-sm text-slate-700 whitespace-pre-line bg-slate-50 rounded-xl p-3.5">{{ $pesanan->catatan_pesanan }}</p>
            </div>

            @if($pesanan->metode_bayar === 'qris' && ($pesanan->status_pesanan === 'menunggu_bayar' || $pesanan->status_bayar === 'ditolak'))
                <div class="bg-white rounded-2xl border border-amber-200 p-5 space-y-3">
                    <h2 class="text-sm font-bold text-amber-900">
                        {{ $pesanan->status_bayar === 'ditolak' ? 'Bukti QRIS Ditolak — Silakan Upload Ulang' : 'Upload Bukti Pembayaran QRIS' }}
                    </h2>
                    <form action="{{ route('pengguna.pesanan.bukti-qris', $pesanan->kode_pesanan) }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                        @csrf
                        <input type="file" name="bukti_bayar_pengguna" accept="image/jpeg,image/png,image/webp" required class="w-full text-xs">
                        <button type="submit" class="px-4 py-2 rounded-xl bg-[#004ac6] text-white text-xs font-semibold">Kirim Bukti QRIS</button>
                    </form>
                </div>
            @endif

            <div class="bg-white rounded-2xl border border-slate-200 p-5 space-y-3">
                <h2 class="text-sm font-bold text-slate-900">Bukti Pengerjaan ({{ $pesanan->buktiPengerjaan->count() }})</h2>
                @forelse($pesanan->buktiPengerjaan as $b)
                    <div class="p-3 rounded-xl border border-slate-100 flex flex-col sm:flex-row gap-3 items-start">
                        @if($b->foto_pengerjaan)
                            <img src="{{ route('media.bukti-kerja', $b->id_bukti_pengerjaan) }}" alt="Bukti pengerjaan" class="w-28 h-28 object-cover rounded-lg" loading="lazy">
                        @else
                            <div class="w-28 h-28 rounded-lg bg-slate-100 flex items-center justify-center text-[10px] text-slate-400 text-center p-2">Foto telah dihapus (&gt;7 hari)</div>
                        @endif
                        <div class="text-xs space-y-1">
                            <span class="px-2 py-0.5 rounded-full font-bold uppercase {{ $b->status_verifikasi_admin === 'disetujui' ? 'bg-emerald-100 text-emerald-700' : ($b->status_verifikasi_admin === 'ditolak' ? 'bg-red-100 text-red-700' : 'bg-amber-100 text-amber-700') }}">
                                {{ $b->status_verifikasi_admin }}
                            </span>
                            <p class="text-slate-700">{{ $b->keterangan ?: 'Tidak ada keterangan.' }}</p>
                            <p class="text-slate-400">{{ optional($b->uploaded_at)->format('d M Y H:i') }} WIB</p>
                        </div>
                    </div>
                @empty
                    <p class="text-xs text-slate-400">Belum ada bukti pengerjaan yang diunggah.</p>
                @endforelse
            </div>

            @if($pesanan->status_pesanan === 'selesai')
                <div class="bg-white rounded-2xl border border-emerald-200 p-5 space-y-3">
                    <h2 class="text-sm font-bold text-emerald-900">Rating &amp; Ulasan</h2>
                    @if($pesanan->ulasan)
                        <div class="text-sm font-bold text-amber-500">{{ str_repeat('★', $pesanan->ulasan->rating) }} ({{ $pesanan->ulasan->rating }}/5)</div>
                        <p class="text-xs text-slate-700">{{ $pesanan->ulasan->ulasan ?: 'Tanpa komentar.' }}</p>
                    @else
                        <form action="{{ route('pengguna.pesanan.ulasan', $pesanan->kode_pesanan) }}" method="POST" class="space-y-3">
                            @csrf
                            <select name="rating" required class="px-3 py-2 text-xs border border-slate-200 rounded-xl">
                                <option value="5">5 Bintang - Sangat Baik</option>
                                <option value="4">4 Bintang - Baik</option>
                                <option value="3">3 Bintang - Cukup</option>
                                <option value="2">2 Bintang - Kurang</option>
                                <option value="1">1 Bintang - Buruk</option>
                            </select>
                            <textarea name="ulasan" rows="2" placeholder="Tulis komentar (opsional)..." class="w-full px-3 py-2 text-xs border border-slate-200 rounded-xl"></textarea>
                            <button type="submit" class="px-4 py-2 rounded-xl bg-[#004ac6] text-white text-xs font-semibold">Kirim Ulasan (1×)</button>
                        </form>
                    @endif
                </div>
            @endif
        </div>

        <div class="space-y-4">
            <div class="bg-white rounded-2xl border border-slate-200 p-5 space-y-2 text-xs">
                <h3 class="font-bold text-slate-900 text-sm">Ringkasan</h3>
                <div class="flex justify-between"><span>Tarif Flat</span><strong class="text-[#004ac6]">Rp{{ number_format($pesanan->estimasi_biaya, 0, ',', '.') }}</strong></div>
                <div class="flex justify-between"><span>Metode Bayar</span><strong class="uppercase">{{ $pesanan->metode_bayar }}</strong></div>
                <div class="flex justify-between"><span>Mitra</span><strong id="mitra-name">{{ $pesanan->penyedia->nama_lengkap ?? 'Mencari...' }}</strong></div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200 p-5 space-y-2">
                @if($waMitra)
                    <a href="{{ $waMitra }}" target="_blank" class="w-full inline-flex items-center justify-center gap-2 py-2.5 rounded-xl bg-emerald-600 text-white text-xs font-bold">
                        <i data-lucide="message-circle" class="w-4 h-4"></i> Chat Mitra (WA)
                    </a>
                @endif
                <a href="{{ $waCs }}" target="_blank" class="w-full inline-flex items-center justify-center gap-2 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold">
                    Hubungi CS (WA)
                </a>
                @if($pesanan->bolehDibatalkanPengguna())
                    <form action="{{ route('pengguna.pesanan.batal', $pesanan->kode_pesanan) }}" method="POST" onsubmit="return confirm('Batalkan pesanan ini?')">
                        @csrf
                        <button type="submit" class="w-full py-2.5 rounded-xl bg-red-50 hover:bg-red-100 text-red-700 text-xs font-bold">Batalkan Pesanan</button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@if(in_array($pesanan->status_pesanan, ['menunggu_bayar', 'menunggu_konfirmasi', 'diproses'], true))
@push('scripts')
<script>
    // Polling HTTP selektif (berhenti otomatis saat tab tidak aktif)
    const pollUrl = @json(route('pengguna.pesanan.poll', $pesanan->kode_pesanan));
    const intervalMs = {{ (int) config('gotchu.polling_interval_ms', 12000) }};
    let lastUpdated = @json(optional($pesanan->updated_at)->toIso8601String());
    let timer = null;

    async function checkStatus() {
        if (document.hidden) return;
        try {
            const res = await fetch(pollUrl, { headers: { 'Accept': 'application/json' } });
            if (!res.ok) return;
            const data = await res.json();
            document.getElementById('badge-status-pesanan').textContent = data.status_pesanan.replace(/_/g, ' ');
            document.getElementById('badge-status-bayar').textContent = 'Bayar: ' + data.status_bayar;
            if (data.penyedia) document.getElementById('mitra-name').textContent = data.penyedia;
            if (data.updated_at && data.updated_at !== lastUpdated) {
                lastUpdated = data.updated_at;
                window.location.reload();
            }
        } catch (e) {}
    }
    function startPoll() { if (!timer) timer = setInterval(checkStatus, intervalMs); }
    function stopPoll() { if (timer) { clearInterval(timer); timer = null; } }
    document.addEventListener('visibilitychange', () => document.hidden ? stopPoll() : (checkStatus(), startPoll()));
    startPoll();
</script>
@endpush
@endif
