<?php

return [
    'timezone' => 'Asia/Jakarta',
    'jam_buka' => env('GOTCHU_JAM_BUKA', '08:00'),
    'jam_tutup' => env('GOTCHU_JAM_TUTUP', '16:00'),

    'cs_whatsapp' => env('GOTCHU_CS_WA', '08989412511'),
    'cs_whatsapp_link' => 'https://wa.me/628989412511',
    'email' => env('GOTCHU_EMAIL', 'gchu40137@gmail.com'),
    'instagram' => env('GOTCHU_INSTAGRAM', 'https://www.instagram.com/gotchu.26?dmpr=NGU5YWV3a25lcWcy'),
    'instagram_handle' => '@gotchu.26',

    'rejected_proof_retention_days' => 7,
    'polling_interval_ms' => 12000,
];
