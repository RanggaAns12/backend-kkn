<?php

namespace Database\Seeders;

use App\Models\CompanyStatistic;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class CompanyStatisticSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        CompanyStatistic::truncate();
        Schema::enableForeignKeyConstraints();

        $stats = [
            [
                'title' => 'Tahun Pengalaman',
                'value' => '10+',
                'icon' => 'ShieldCheckIcon',
                'order' => 1,
                'status' => 'active'
            ],
            [
                'title' => 'Proyek Selesai',
                'value' => '250+',
                'icon' => 'BuildingOffice2Icon',
                'order' => 2,
                'status' => 'active'
            ],
            [
                'title' => 'Tingkat Kepuasan Klien',
                'value' => '98%',
                'icon' => 'HandThumbsUpIcon',
                'order' => 3,
                'status' => 'active'
            ],
            [
                'title' => 'Layanan & Konsultasi',
                'value' => '24/7',
                'icon' => 'PhoneIcon',
                'order' => 4,
                'status' => 'active'
            ],
        ];

        foreach ($stats as $stat) {
            CompanyStatistic::create($stat);
        }
    }
}
