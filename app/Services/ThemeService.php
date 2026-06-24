<?php

namespace App\Services;

use Carbon\Carbon;

class ThemeService
{
    /**
     * Menentukan nuansa tema berdasarkan rentang waktu yang dikonfigurasi di .env.
     */
    public function getCurrentTheme(): string
    {
        $timezone = config('theme.timezone', 'Asia/Jakarta');
        $startTime = config('theme.start_time', '08:00:00');
        $endTime = config('theme.end_time', '17:00:00');

        $waktuSekarang = Carbon::now($timezone);
        $jamMulai = Carbon::createFromTimeString($startTime, $timezone);
        $jamSelesai = Carbon::createFromTimeString($endTime, $timezone);

        if ($waktuSekarang->between($jamMulai, $jamSelesai)) {
            return 'fabrikasi'; // Jam kerja
        }

        return 'renovasi'; // Di luar jam kerja
    }
}
