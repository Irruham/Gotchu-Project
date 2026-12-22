<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BuktiPengerjaan extends Model
{
    protected $table = 'bukti_pengerjaan';
    protected $primaryKey = 'id_bukti_pengerjaan';
    public $timestamps = false;

    protected $fillable = [
        'id_pesanan',
        'foto_pengerjaan',
        'keterangan',
        'status_verifikasi_admin',
        'uploaded_at',
    ];

    protected function casts(): array
    {
        return [
            'uploaded_at' => 'datetime',
        ];
    }

    public function pesanan(): BelongsTo
    {
        return $this->belongsTo(Pesanan::class, 'id_pesanan', 'id_pesanan');
    }
}
