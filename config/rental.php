<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Rental Information
    |--------------------------------------------------------------------------
    |
    | Pengaturan umum rental motor yang digunakan di seluruh aplikasi.
    |
    */

    'nama_rental' => env('RENTAL_NAME', 'MotoRent'),

    'admin_whatsapp' => env('ADMIN_WHATSAPP', '6281234567890'),

    'admin_email' => env('ADMIN_EMAIL', 'admin@rental.com'),

    'admin_password' => env('ADMIN_PASSWORD'),

    'biaya_antar' => (int) env('RENTAL_BIAYA_ANTAR', 25000),

    'alamat' => env('RENTAL_ADDRESS', 'Jl. Raya Pahlawan No. 88, Surabaya'),

    'jam_operasional' => env('RENTAL_OPEN_HOURS', 'Setiap hari, 07.00 - 21.00 WIB'),
];
