<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Cache;

class Jasa extends Model
{
    public const CACHE_KEY = 'gotchu_katalog_jasa';

    protected $table = 'jasa';
    protected $primaryKey = 'id_jasa';
    public $timestamps = false;

    protected $fillable = [
        'nama_jasa',
        'tipe_jasa',
        'deskripsi',
        'harga_dasar',
        'ilustrasi_foto',
    ];

    protected function casts(): array
    {
        return [
            'harga_dasar' => 'decimal:2',
        ];
    }

    protected static function booted(): void
    {
        static::saved(fn () => Cache::forget(self::CACHE_KEY));
        static::deleted(fn () => Cache::forget(self::CACHE_KEY));
    }

    public static function katalogCached()
    {
        $rows = Cache::remember(self::CACHE_KEY, now()->addHours(12), function () {
            return self::query()->orderBy('id_jasa')->get()->map->getAttributes()->all();
        });

        return self::hydrate(is_array($rows) ? $rows : []);
    }

    public function pesanan(): HasMany
    {
        return $this->hasMany(Pesanan::class, 'id_jasa', 'id_jasa');
    }
}
