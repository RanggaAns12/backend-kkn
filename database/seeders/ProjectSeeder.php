<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        Project::truncate();
        Schema::enableForeignKeyConstraints();

        $projects = [
            [
                'name' => 'Pabrik Sepatu Olahraga',
                'category' => 'Konstruksi Baja',
                'icon_name' => 'BuildingOffice2Icon',
                'thumbnail' => 'https://images.unsplash.com/photo-1541888086225-f6740f9e81b8?auto=format&fit=crop&q=80&w=1200',
                'location' => 'Majalengka, Jawa Barat',
                'client' => 'PT. Sepatu Atletik Global',
                'date' => '2025-08-10',
                'description' => 'Pembangunan fasilitas produksi sepatu olahraga menggunakan struktur baja modern dan sistem konstruksi berkualitas tinggi.',
                'is_featured' => true,
                'status' => 'published',
            ],
            [
                'name' => 'Gudang Pendingin (Cold Storage)',
                'category' => 'Pabrikasi',
                'icon_name' => 'SnowflakeIcon',
                'thumbnail' => 'https://images.unsplash.com/photo-1563228945-8bb28a9b3d07?auto=format&fit=crop&q=80&w=1200',
                'location' => 'Pelabuhan Muara Baru, Jakarta',
                'client' => 'PT. Maritim Seafood',
                'date' => '2025-05-20',
                'description' => 'Pembangunan gudang pendingin industri dengan sistem kontrol suhu modern dan efisiensi energi tinggi.',
                'is_featured' => true,
                'status' => 'published',
            ],
            [
                'name' => 'Ekspansi Pabrik Tekstil',
                'category' => 'Renovasi Industri',
                'icon_name' => 'WrenchScrewdriverIcon',
                'thumbnail' => 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&q=80&w=1200',
                'location' => 'Baleendah, Bandung',
                'client' => 'PT. Tekstil Indah Makmur',
                'date' => '2024-11-15',
                'description' => 'Perluasan area produksi tekstil melalui renovasi fasilitas industri dan optimalisasi tata ruang.',
                'is_featured' => true,
                'status' => 'published',
            ],
            [
                'name' => 'Pembangunan Menara Pengolahan Air (WTP)',
                'category' => 'Engineering',
                'icon_name' => 'BeakerIcon',
                'thumbnail' => 'https://images.unsplash.com/photo-1623912185292-0b73c4155b46?auto=format&fit=crop&q=80&w=1200',
                'location' => 'Kawasan Industri Kendal',
                'client' => 'PT. Air Bersih Mandiri',
                'date' => '2026-01-10',
                'description' => 'Pembangunan fasilitas Water Treatment Plant lengkap dengan sistem perpipaan dan instalasi industri.',
                'is_featured' => true,
                'status' => 'published',
            ],
        ];

        foreach ($projects as $proj) {
            Project::create(array_merge($proj, [
                'slug' => Str::slug($proj['name']),
            ]));
        }
    }
}
