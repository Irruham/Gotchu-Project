<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Pembersihan otomatis foto bukti_pengerjaan yang ditolak (> 7 hari)
Schedule::command('gotchu:cleanup-rejected-proofs')->daily();
