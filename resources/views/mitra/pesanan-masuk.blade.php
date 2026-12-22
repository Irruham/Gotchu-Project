@extends('layouts.app')

@section('title', 'Pesanan Masuk (Broadcast) - Mitra Gotchu')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-extrabold text-[#131b2e]">Pesanan Masuk (Siapa Cepat Dia Dapat)</h1>
            <p class="text-sm text-slate-500">Menekan <strong>Tolak</strong> hanya menyembunyikan pesanan dari panel Anda, tidak mengganggu mitra lain.</p>
        </div>
        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-[#eaedff] text-[#004ac6]">
            Auto-refresh: <span id="poll-indicator">Aktif</span>
        </span>
    </div>

    @if(!$isBuka)
        <div class="p-4 rounded-xl bg-amber-50 border border-amber-200 text-amber-900 text-sm">
            Di luar jam operasional (<strong>{{ \App\Support\GotchuHelper::jamOperasionalLabel() }}</strong>). Pengambilan pesanan sementara terkunci.
        </div>
    @endif

    <div class="space-y-4">
        @forelse($orders as $order)
            <div class="bg-white rounded-2xl border border-slate-200 p-5 space-y-3">
                <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-2 text-xs">
                        <span class="font-mono font-bold text-[#004ac6] bg-[#f2f3ff] px-2 py-0.5 rounded">{{ $order->kode_pesanan }}</span>
                        <span class="font-bold text-slate-800">{{ $order->jasa->nama_jasa ?? '-' }}</span>
                        <span class="uppercase px-2 py-0.5 rounded-full bg-slate-100 text-slate-600 font-semibold">{{ $order->metode_bayar }}</span>
                    </div>
                    <span class="font-heading text-lg font-extrabold text-[#006058]">Rp{{ number_format($order->estimasi_biaya, 0, ',', '.') }}</span>
                </div>
                <p class="text-xs text-slate-700 bg-slate-50 rounded-xl p-3 whitespace-pre-line">{{ $order->catatan_pesanan }}</p>
                <div class="flex flex-wrap items-center justify-between gap-3 pt-1">
                    <div class="text-xs text-slate-500">Pemesan: <strong>{{ $order->pengguna->nama_lengkap ?? '-' }}</strong> • Jadwal: {{ optional($order->jadwal_pesanan)->format('d M Y H:i') }} WIB</div>
                    <div class="flex items-center gap-2">
                        <form action="{{ route('mitra.pesanan.tolak', $order->kode_pesanan) }}" method="POST">
                            @csrf
                            <button type="submit" class="px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-red-50 hover:text-red-700 text-slate-600 text-xs font-bold">Tolak / Abaikan</button>
                        </form>
                        <form action="{{ route('mitra.pesanan.terima', $order->kode_pesanan) }}" method="POST">
                            @csrf
                            <button type="submit" {{ !$isBuka ? 'disabled' : '' }} class="px-4 py-2 rounded-xl bg-[#004ac6] hover:bg-[#1d4ed8] disabled:bg-slate-300 text-white text-xs font-bold">Terima Pesanan</button>
                        </form>
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-2xl border border-slate-200 p-10 text-center text-sm text-slate-500">
                Belum ada pesanan masuk saat ini.
            </div>
        @endforelse
    </div>

    <div>{{ $orders->links() }}</div>
</div>
@endsection

@push('scripts')
<script>
    const pollUrl = @json(route('mitra.pesanan-masuk.poll'));
    const initialCount = {{ $orders->total() }};
    const intervalMs = {{ (int) config('gotchu.polling_interval_ms', 12000) }};
    let timer = null;

    async function pollOrders() {
        if (document.hidden) return;
        try {
            const res = await fetch(pollUrl, { headers: { 'Accept': 'application/json' } });
            if (!res.ok) return;
            const data = await res.json();
            if (data.count !== initialCount) {
                window.location.reload();
            }
        } catch (e) {}
    }
    function startPoll() {
        document.getElementById('poll-indicator').textContent = 'Aktif';
        if (!timer) timer = setInterval(pollOrders, intervalMs);
    }
    function stopPoll() {
        document.getElementById('poll-indicator').textContent = 'Dijeda';
        if (timer) { clearInterval(timer); timer = null; }
    }
    document.addEventListener('visibilitychange', () => document.hidden ? stopPoll() : (pollOrders(), startPoll()));
    startPoll();
</script>
@endpush
