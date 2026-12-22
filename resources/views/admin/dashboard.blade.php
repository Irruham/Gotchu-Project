@extends('layouts.app')

@section('title', 'Dashboard Admin - Gotchu')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-extrabold text-[#131b2e]">Dashboard Admin</h1>
            <p class="text-sm text-slate-500">
                Jam Operasional: <strong>{{ \App\Support\GotchuHelper::jamOperasionalLabel() }}</strong> —
                CRUD Jasa saat ini: <strong class="{{ $isBuka ? 'text-amber-600' : 'text-emerald-600' }}">{{ $isBuka ? 'TERKUNCI (Sedang Buka)' : 'TERBUKA (Sedang Tutup)' }}</strong>
            </p>
        </div>
        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-[#eaedff] text-[#004ac6]">
            Auto-check antrian: <span id="poll-admin-status">Aktif</span>
        </span>
    </div>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-5">
            <span class="text-xs font-semibold text-slate-400 uppercase">Verifikasi Akun</span>
            <div id="stat-akun" class="font-heading text-2xl font-extrabold text-amber-600 mt-1">{{ $stats['akun_menunggu'] }}</div>
            <a href="{{ route('admin.pengguna.index', ['status_verifikasi' => 'menunggu']) }}" class="text-[11px] font-semibold text-[#004ac6] hover:underline">Periksa &rarr;</a>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5">
            <span class="text-xs font-semibold text-slate-400 uppercase">Verifikasi Bayar</span>
            <div id="stat-bayar" class="font-heading text-2xl font-extrabold text-[#004ac6] mt-1">{{ $stats['bayar_menunggu'] }}</div>
            <a href="{{ route('admin.pesanan.index', ['status_bayar' => 'menunggu']) }}" class="text-[11px] font-semibold text-[#004ac6] hover:underline">Periksa &rarr;</a>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5">
            <span class="text-xs font-semibold text-slate-400 uppercase">Verifikasi Bukti Kerja</span>
            <div id="stat-bukti" class="font-heading text-2xl font-extrabold text-indigo-600 mt-1">{{ $stats['bukti_menunggu'] }}</div>
            <a href="{{ route('admin.pesanan.index', ['status_pesanan' => 'diproses']) }}" class="text-[11px] font-semibold text-[#004ac6] hover:underline">Periksa &rarr;</a>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 p-5">
            <span class="text-xs font-semibold text-slate-400 uppercase">Transaksi Terverifikasi</span>
            <div class="font-heading text-2xl font-extrabold text-[#006058] mt-1">Rp{{ number_format($stats['total_transaksi'], 0, ',', '.') }}</div>
            <span class="text-[11px] text-slate-500">{{ $stats['pesanan_total'] }} total pesanan</span>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-x-auto">
        <div class="p-4 border-b border-slate-100 flex items-center justify-between">
            <h2 class="text-base font-bold text-slate-900">Pesanan Terbaru</h2>
            <a href="{{ route('admin.pesanan.index') }}" class="text-xs font-semibold text-[#004ac6] hover:underline">Semua Pesanan &rarr;</a>
        </div>
        <table class="w-full text-left text-xs">
            <thead class="bg-slate-50 text-slate-500 uppercase">
                <tr>
                    <th class="p-3.5">Kode</th>
                    <th class="p-3.5">Pengguna</th>
                    <th class="p-3.5">Jasa</th>
                    <th class="p-3.5">Mitra</th>
                    <th class="p-3.5">Bayar</th>
                    <th class="p-3.5">Status</th>
                    <th class="p-3.5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($pesananTerbaru as $p)
                    <tr>
                        <td class="p-3.5 font-mono font-bold text-[#004ac6]">{{ $p->kode_pesanan }}</td>
                        <td class="p-3.5">{{ $p->pengguna->nama_lengkap ?? '-' }}</td>
                        <td class="p-3.5">{{ $p->jasa->nama_jasa ?? '-' }}</td>
                        <td class="p-3.5">{{ $p->penyedia->nama_lengkap ?? 'Broadcast' }}</td>
                        <td class="p-3.5 uppercase">{{ $p->metode_bayar }} ({{ $p->status_bayar }})</td>
                        <td class="p-3.5 uppercase font-semibold">{{ str_replace('_', ' ', $p->status_pesanan) }}</td>
                        <td class="p-3.5 text-right"><a href="{{ route('admin.pesanan.show', $p->kode_pesanan) }}" class="text-[#004ac6] font-bold hover:underline">Detail</a></td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="p-8 text-center text-slate-400">Belum ada pesanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
    const pollUrl = @json(route('admin.dashboard.poll'));
    const intervalMs = {{ (int) config('gotchu.polling_interval_ms', 12000) }};
    let timer = null;

    async function pollAdmin() {
        if (document.hidden) return;
        try {
            const res = await fetch(pollUrl, { headers: { 'Accept': 'application/json' } });
            if (!res.ok) return;
            const d = await res.json();
            document.getElementById('stat-akun').textContent = d.akun_menunggu;
            document.getElementById('stat-bayar').textContent = d.bayar_menunggu;
            document.getElementById('stat-bukti').textContent = d.bukti_menunggu;
        } catch (e) {}
    }
    function startPoll() { document.getElementById('poll-admin-status').textContent = 'Aktif'; if (!timer) timer = setInterval(pollAdmin, intervalMs); }
    function stopPoll() { document.getElementById('poll-admin-status').textContent = 'Dijeda'; if (timer) { clearInterval(timer); timer = null; } }
    document.addEventListener('visibilitychange', () => document.hidden ? stopPoll() : (pollAdmin(), startPoll()));
    startPoll();
</script>
@endpush
