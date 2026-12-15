<?php

return [

    /*
    |--------------------------------------------------------------------------
    | QR Code / Attendance Configuration
    |--------------------------------------------------------------------------
    */

    // Duration (in seconds) a QR session remains valid.
    'qr_ttl' => env('QR_TTL_SECONDS', 900),

    // Quiet-zone margin around the QR code (SVG modules).
    'qr_margin' => 4,

    // Rate limit: scan attempts per minute.
    'rate_limit' => env('SCAN_RATE_LIMIT', 5),

];
