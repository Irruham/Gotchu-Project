<?php

namespace App\Console\Commands;

use App\Models\BuktiPengerjaan;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class CleanupRejectedProofs extends Command
{
    protected $signature = 'gotchu:cleanup-rejected-proofs';
    protected $description = 'Hapus file fisik foto bukti_pengerjaan yang ditolak setelah melewati masa simpan 7 hari.';

    public function handle(): int
    {
        $days = (int) config('gotchu.rejected_proof_retention_days', 7);
        $cutoff = now()->subDays($days);

        $records = BuktiPengerjaan::query()
            ->where('status_verifikasi_admin', 'ditolak')
            ->whereNotNull('foto_pengerjaan')
            ->where('uploaded_at', '<=', $cutoff)
            ->get();

        $deleted = 0;
        foreach ($records as $record) {
            if ($record->foto_pengerjaan) {
                foreach (['local', 'public'] as $disk) {
                    if (Storage::disk($disk)->exists($record->foto_pengerjaan)) {
                        Storage::disk($disk)->delete($record->foto_pengerjaan);
                    }
                }
            }

            // Pertahankan baris data sebagai riwayat, kosongkan path foto
            $record->update(['foto_pengerjaan' => null]);
            $deleted++;
        }

        $this->info("Berhasil membersihkan {$deleted} file bukti pengerjaan yang ditolak (>{$days} hari).");

        return self::SUCCESS;
    }
}
