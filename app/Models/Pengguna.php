<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Pengguna extends Authenticatable
{
    use Notifiable;

    protected $table = 'pengguna';
    protected $primaryKey = 'id_pengguna';

    protected $fillable = [
        'nama_lengkap',
        'email',
        'password',
        'no_hp',
        'alamat',
        'role',
        'foto_verifikasi',
        'status_verifikasi',
        'status_akun',
        'pesan_peringatan',
        'data_terkunci',
    ];

    protected $hidden = [
        'password',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'data_terkunci' => 'boolean',
        ];
    }

    public function getRememberTokenName(): string
    {
        return '';
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isPenyediaJasa(): bool
    {
        return $this->role === 'penyedia_jasa';
    }

    public function isPengguna(): bool
    {
        return $this->role === 'pengguna';
    }

    public function isTerverifikasi(): bool
    {
        return $this->status_verifikasi === 'terverifikasi';
    }

    public function isDiblokirAtauSuspend(): bool
    {
        return in_array($this->status_akun, ['suspend', 'blokir'], true);
    }

    public function pesananPengguna(): HasMany
    {
        return $this->hasMany(Pesanan::class, 'id_pengguna', 'id_pengguna');
    }

    public function pesananPenyedia(): HasMany
    {
        return $this->hasMany(Pesanan::class, 'id_penyedia', 'id_pengguna');
    }

    public function ulasanDiberikan(): HasMany
    {
        return $this->hasMany(Ulasan::class, 'id_pengguna', 'id_pengguna');
    }

    public function ulasanDiterima(): HasMany
    {
        return $this->hasMany(Ulasan::class, 'id_penyedia', 'id_pengguna');
    }
}
