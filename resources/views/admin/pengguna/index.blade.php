@extends('layouts.app')

@section('title', 'Kelola Pengguna & Verifikasi - Admin Gotchu')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">
    <h1 class="text-2xl font-extrabold text-[#131b2e]">Kelola Akun, Verifikasi &amp; Mitra</h1>

    <!-- Pengajuan Perubahan Profil Mitra -->
    @if(!empty($pengajuanProfil))
        <div class="bg-amber-50/70 rounded-2xl border border-amber-200 p-5 space-y-3">
            <h2 class="text-sm font-bold text-amber-900">Pengajuan Perubahan Profil Mitra ({{ count($pengajuanProfil) }})</h2>
            @foreach($pengajuanProfil as $req)
                <div class="bg-white rounded-xl border border-amber-200 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                    <div>
                        <div class="font-bold text-slate-900">{{ $req['nama_lama'] }} &rarr; {{ $req['nama_lengkap'] }}</div>
                        <div class="text-slate-600">HP baru: {{ $req['no_hp'] }} • Alamat: {{ $req['alamat'] ?? '-' }} • Alasan: {{ $req['alasan'] ?? '-' }}</div>
                    </div>
                    <div class="flex gap-2 shrink-0">
                        <form action="{{ route('admin.pengajuan-profil.approve', $req['id_pengguna']) }}" method="POST">
                            @csrf
                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-600 text-white font-semibold">Setujui</button>
                        </form>
                        <form action="{{ route('admin.pengajuan-profil.reject', $req['id_pengguna']) }}" method="POST">
                            @csrf
                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-red-50 text-red-700 font-semibold">Tolak</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    <!-- Form Tambah Mitra Baru -->
    <div class="bg-white rounded-2xl border border-slate-200 p-5">
        <h2 class="text-sm font-bold text-slate-900 mb-3">Tambah Akun Penyedia Jasa (Mitra) Baru</h2>
        <form action="{{ route('admin.pengguna.penyedia.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-5 gap-2.5 text-xs">
            @csrf
            <input type="text" name="nama_lengkap" placeholder="Nama Lengkap" required class="px-3 py-2 border border-slate-200 rounded-xl">
            <input type="email" name="email" placeholder="Email" required class="px-3 py-2 border border-slate-200 rounded-xl">
            <input type="text" name="no_hp" placeholder="No. HP/WA" required class="px-3 py-2 border border-slate-200 rounded-xl">
            <input type="password" name="password" placeholder="Password (min 8)" required class="px-3 py-2 border border-slate-200 rounded-xl">
            <button type="submit" class="px-4 py-2 rounded-xl bg-[#004ac6] text-white font-semibold">Buat Akun Mitra</button>
        </form>
    </div>

    <!-- Filter -->
    <div class="flex flex-wrap gap-2 text-xs font-semibold">
        <a href="{{ route('admin.pengguna.index') }}" class="px-3 py-1.5 rounded-lg {{ !request('role') && !request('status_verifikasi') ? 'bg-[#004ac6] text-white' : 'bg-white border border-slate-200 text-slate-600' }}">Semua</a>
        <a href="{{ route('admin.pengguna.index', ['role' => 'pengguna']) }}" class="px-3 py-1.5 rounded-lg {{ request('role') === 'pengguna' ? 'bg-[#004ac6] text-white' : 'bg-white border border-slate-200 text-slate-600' }}">Pengguna</a>
        <a href="{{ route('admin.pengguna.index', ['role' => 'penyedia_jasa']) }}" class="px-3 py-1.5 rounded-lg {{ request('role') === 'penyedia_jasa' ? 'bg-[#004ac6] text-white' : 'bg-white border border-slate-200 text-slate-600' }}">Mitra</a>
        <a href="{{ route('admin.pengguna.index', ['status_verifikasi' => 'menunggu']) }}" class="px-3 py-1.5 rounded-lg {{ request('status_verifikasi') === 'menunggu' ? 'bg-amber-600 text-white' : 'bg-white border border-slate-200 text-slate-600' }}">Menunggu Verifikasi</a>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 overflow-x-auto">
        <table class="w-full text-left text-xs">
            <thead class="bg-slate-50 text-slate-500 uppercase border-b border-slate-200">
                <tr>
                    <th class="p-3.5">Akun</th>
                    <th class="p-3.5">Role</th>
                    <th class="p-3.5">Verifikasi</th>
                    <th class="p-3.5">Moderasi Status Akun</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($users as $u)
                    <tr>
                        <td class="p-3.5">
                            <div class="font-bold text-slate-900">{{ $u->nama_lengkap }}</div>
                            <div class="text-slate-500">{{ $u->email }} • {{ $u->no_hp }}</div>
                            @if($u->foto_verifikasi)
                                <a href="{{ route('media.verifikasi', $u->id_pengguna) }}" target="_blank" rel="noopener" class="text-[#004ac6] font-semibold hover:underline">Lihat Foto Verifikasi</a>
                            @endif
                        </td>
                        <td class="p-3.5 uppercase font-semibold">{{ str_replace('_', ' ', $u->role) }}</td>
                        <td class="p-3.5">
                            <form action="{{ route('admin.pengguna.verifikasi', $u->id_pengguna) }}" method="POST" class="flex items-center gap-1.5">
                                @csrf
                                <select name="status_verifikasi" class="px-2 py-1 border border-slate-200 rounded-lg text-[11px]">
                                    <option value="terverifikasi" {{ $u->status_verifikasi === 'terverifikasi' ? 'selected' : '' }}>terverifikasi</option>
                                    <option value="ditolak" {{ $u->status_verifikasi === 'ditolak' ? 'selected' : '' }}>ditolak</option>
                                </select>
                                <button type="submit" class="px-2.5 py-1 rounded-lg bg-[#004ac6] text-white font-semibold text-[11px]">OK</button>
                            </form>
                        </td>
                        <td class="p-3.5">
                            <form action="{{ route('admin.pengguna.status', $u->id_pengguna) }}" method="POST" class="flex flex-wrap items-center gap-1.5">
                                @csrf
                                <select name="status_akun" class="px-2 py-1 border border-slate-200 rounded-lg text-[11px]">
                                    @foreach(['aktif','peringatan','suspend','blokir'] as $st)
                                        <option value="{{ $st }}" {{ $u->status_akun === $st ? 'selected' : '' }}>{{ $st }}</option>
                                    @endforeach
                                </select>
                                <input type="text" name="pesan_peringatan" value="{{ $u->pesan_peringatan }}" placeholder="Catatan / alasan..." class="px-2 py-1 border border-slate-200 rounded-lg text-[11px] w-40">
                                <label class="inline-flex items-center gap-1 text-[11px]">
                                    <input type="checkbox" name="data_terkunci" value="1" {{ $u->data_terkunci ? 'checked' : '' }}> Kunci
                                </label>
                                <button type="submit" class="px-2.5 py-1 rounded-lg bg-slate-800 text-white font-semibold text-[11px]">Simpan</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div>{{ $users->links() }}</div>
</div>
@endsection
