<?php

namespace App\Support;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;

class GotchuHelper
{
    public static function nowWib(): Carbon
    {
        return Carbon::now(config('gotchu.timezone', 'Asia/Jakarta'));
    }

    public static function isJamOperasional(): bool
    {
        $now = self::nowWib();
        $buka = Carbon::createFromFormat('H:i', config('gotchu.jam_buka', '08:00'), $now->timezone)
            ->setDate($now->year, $now->month, $now->day);
        $tutup = Carbon::createFromFormat('H:i', config('gotchu.jam_tutup', '16:00'), $now->timezone)
            ->setDate($now->year, $now->month, $now->day);

        return $now->betweenIncluded($buka, $tutup);
    }

    public static function jamOperasionalLabel(): string
    {
        return config('gotchu.jam_buka', '08:00') . ' – ' . config('gotchu.jam_tutup', '16:00') . ' WIB';
    }

    public static function waLink(?string $phone, string $message = ''): string
    {
        $digits = preg_replace('/[^0-9]/', '', (string) $phone);
        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        } elseif (!str_starts_with($digits, '62') && $digits !== '') {
            $digits = '62' . $digits;
        }

        $url = 'https://wa.me/' . $digits;
        if ($message !== '') {
            $url .= '?text=' . urlencode($message);
        }

        return $url;
    }

    public static function csWaLink(string $message = ''): string
    {
        return self::waLink(config('gotchu.cs_whatsapp'), $message);
    }

    /*
    |--------------------------------------------------------------------------
    | Local JSON storage for Provider "Tolak / Abaikan Pesanan" (No DB change)
    |--------------------------------------------------------------------------
    */
    public static function hiddenOrderIds(int $providerId): array
    {
        $path = "hidden_orders/{$providerId}.json";
        if (!Storage::disk('local')->exists($path)) {
            return [];
        }

        $data = json_decode(Storage::disk('local')->get($path), true);

        return is_array($data) ? array_map('intval', $data) : [];
    }

    public static function hideOrderForProvider(int $providerId, int $orderId): void
    {
        $ids = self::hiddenOrderIds($providerId);
        if (!in_array($orderId, $ids, true)) {
            $ids[] = $orderId;
        }

        Storage::disk('local')->put("hidden_orders/{$providerId}.json", json_encode(array_values($ids)));
    }

    /*
    |--------------------------------------------------------------------------
    | Local JSON storage for Provider Profile Change Requests (No DB change)
    |--------------------------------------------------------------------------
    */
    public static function getProfilRequest(int $providerId): ?array
    {
        $path = "pengajuan_profil/{$providerId}.json";
        if (!Storage::disk('local')->exists($path)) {
            return null;
        }

        $data = json_decode(Storage::disk('local')->get($path), true);

        return is_array($data) ? $data : null;
    }

    public static function allProfilRequests(): array
    {
        $files = Storage::disk('local')->files('pengajuan_profil');
        $requests = [];
        foreach ($files as $file) {
            if (!str_ends_with($file, '.json')) {
                continue;
            }
            $data = json_decode(Storage::disk('local')->get($file), true);
            if (is_array($data)) {
                $requests[] = $data;
            }
        }

        return $requests;
    }

    public static function saveProfilRequest(int $providerId, array $payload): void
    {
        Storage::disk('local')->put("pengajuan_profil/{$providerId}.json", json_encode($payload, JSON_PRETTY_PRINT));
    }

    public static function deleteProfilRequest(int $providerId): void
    {
        $path = "pengajuan_profil/{$providerId}.json";
        if (Storage::disk('local')->exists($path)) {
            Storage::disk('local')->delete($path);
        }
    }
}
