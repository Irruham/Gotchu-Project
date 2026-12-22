<?php

namespace App\Http\Controllers;

use App\Models\BuktiPengerjaan;
use App\Models\Pengguna;
use App\Models\Pesanan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ProtectedMediaController extends Controller
{
    public function verification(Pengguna $pengguna): StreamedResponse
    {
        abort_unless(auth()->user()->role === 'admin' || auth()->id() === $pengguna->getKey(), 403);

        return $this->serve($pengguna->foto_verifikasi, 'verifikasi');
    }

    public function payment(Request $request, Pesanan $pesanan, string $kind): StreamedResponse
    {
        abort_unless(in_array($kind, ['pengguna', 'penyedia'], true), 404);

        $user = $request->user();
        $allowed = $user->role === 'admin'
            || (int) $pesanan->id_pengguna === (int) $user->id_pengguna
            || ($kind === 'penyedia' && (int) $pesanan->id_penyedia === (int) $user->id_pengguna);
        abort_unless($allowed, 403);

        $path = $kind === 'pengguna' ? $pesanan->bukti_bayar_pengguna : $pesanan->bukti_bayar_penyedia;

        return $this->serve($path, 'bukti_bayar');
    }

    public function workProof(Request $request, BuktiPengerjaan $bukti): StreamedResponse
    {
        $pesanan = $bukti->pesanan;
        $user = $request->user();
        abort_unless($user->role === 'admin'
            || (int) $pesanan->id_pengguna === (int) $user->id_pengguna
            || (int) $pesanan->id_penyedia === (int) $user->id_pengguna, 403);

        return $this->serve($bukti->foto_pengerjaan, 'bukti_pengerjaan');
    }

    private function serve(?string $path, string $expectedDirectory): StreamedResponse
    {
        abort_if(!$path || str_contains($path, '..') || !str_starts_with($path, $expectedDirectory . '/'), 404);

        // New files use the private local disk; public is a transition fallback for existing uploads.
        $disk = Storage::disk('local')->exists($path) ? 'local' : 'public';
        abort_unless(Storage::disk($disk)->exists($path), 404);

        $mime = Storage::disk($disk)->mimeType($path) ?: 'application/octet-stream';
        abort_unless(in_array($mime, ['image/jpeg', 'image/png', 'image/webp'], true), 404);

        return response()->stream(function () use ($disk, $path) {
            $stream = Storage::disk($disk)->readStream($path);
            abort_unless(is_resource($stream), 404);
            fpassthru($stream);
            fclose($stream);
        }, 200, [
            'Content-Type' => $mime,
            'Content-Disposition' => 'inline',
            'Cache-Control' => 'private, no-store, max-age=0',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}
