<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Theme Configuration
    |--------------------------------------------------------------------------
    |
    | Konfigurasi ini mengatur nuansa tema antarmuka (Frontend Nuxt 4) 
    | yang berubah secara dinamis berdasarkan jam kerja perusahaan.
    |
    */

    'start_time' => env('THEME_START_TIME', '08:00:00'),
    'end_time'   => env('THEME_END_TIME', '17:00:00'),
    'timezone'   => env('THEME_TIMEZONE', 'Asia/Jakarta'),
];
