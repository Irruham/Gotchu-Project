<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pesanan extends Model
{
    protected $table = 'pesanan';
    protected $primaryKey = 'id_pesanan';

    protected $fillable = [
        'kode_pesanan',
        'id_pengguna',
        'id_penyedia',
        'id_jasa',
        'catatan_pesanan',
        'jadwal_pesanan',
        'estimasi_biaya',
        'metode_bayar',
        'bukti_bayar_pengguna',
        'bukti_bayar_penyedia',
        'status_bayar',
        'status_pesanan',
    ];

    protected function casts(): array
    {
        return [
            'jadwal_pesanan' => 'datetime',
            'estimasi_biaya' => 'decimal:2',
        ];
    }

    public function pengguna(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'id_pengguna', 'id_pengguna');
    }

    public function penyedia(): BelongsTo
    {
        return $this->belongsTo(Pengguna::class, 'id_penyedia', 'id_pengguna');
    }

    public function jasa(): BelongsTo
    {
        return $this->belongsTo(Jasa::class, 'id_jasa', 'id_jasa');
    }

    public function buktiPengerjaan(): HasMany
    {
        return $this->hasMany(BuktiPengerjaan::class, 'id_pesanan', 'id_pesanan')->orderByDesc('uploaded_at');
    }

    public function ulasan(): HasOne
    {
        return $this->hasOne(Ulasan::class, 'id_pesanan', 'id_pesanan');
    }

    public function hasApprovedBukti(): bool
    {
        return $this->buktiPengerjaan()->where('status_verifikasi_admin', 'disetujui')->exists();
    }

    public function bolehDibatalkanPengguna(): bool
    {
        return $this->id_penyedia === null
            && in_array($this->status_pesanan, ['menunggu_bayar', 'menunggu_konfirmasi'], true);
    }
}
