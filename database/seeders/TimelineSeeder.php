<?php

namespace Database\Seeders;

use App\Models\Timeline;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class TimelineSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        Timeline::truncate();
        Schema::enableForeignKeyConstraints();

        $timelines = [
            [
                'title' => 'AWAL BERDIRI',
                'description' => 'Didirikan sebagai bengkel las skala menengah yang berfokus pada fabrikasi baja ringan, kanopi, dan pekerjaan konstruksi sederhana.',
                'icon' => 'FlagIcon',
                'status' => 'active',
            ],
            [
                'title' => 'EKSPANSI SUBKONTRAKTOR INDUSTRI',
                'description' => 'Mulai dipercaya menjadi subkontraktor spesialis konstruksi baja untuk pembangunan gudang, pabrik, dan kawasan industri berskala nasional.',
                'icon' => 'BuildingOfficeIcon',
                'status' => 'active',
            ],
            [
                'title' => 'PERIZINAN KONTRAKTOR UTAMA (MAIN CONTRACTOR)',
                'description' => 'Berhasil memperoleh lisensi kontraktor utama dan membangun workshop fabrikasi sendiri dengan kapasitas produksi yang lebih besar.',
                'icon' => 'ShieldCheckIcon',
                'status' => 'active',
            ],
        ];

        foreach ($timelines as $timeline) {
            Timeline::create($timeline);
        }
    }
}
