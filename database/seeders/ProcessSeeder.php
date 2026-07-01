<?php

namespace Database\Seeders;

use App\Models\Process;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class ProcessSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        Process::truncate();
        Schema::enableForeignKeyConstraints();

        $processes = [
            [
                'step' => '01',
                'title' => 'Konsultasi & Tinjauan Lapangan',
                'description' => 'Melakukan survei lokasi, analisis kebutuhan proyek, pengukuran area, identifikasi kondisi lapangan, serta konsultasi teknis bersama klien sebelum proses perencanaan dimulai.',
                'icon' => 'UsersIcon',
                'image_path' => 'https://images.unsplash.com/photo-1503387762-592deb58ef4e?auto=format&fit=crop&q=80&w=1200',
                'order' => 1,
                'status' => 'active'
            ],
            [
                'step' => '02',
                'title' => 'Desain Engineering & Approval',
                'description' => 'Tim engineering menyusun shop drawing, desain struktur, perhitungan teknis, estimasi material, serta dokumen kerja untuk mendapatkan persetujuan sebelum produksi dimulai.',
                'icon' => 'PencilSquareIcon',
                'image_path' => 'https://images.unsplash.com/photo-1503945438517-f65904a52ce6?auto=format&fit=crop&q=80&w=1200',
                'order' => 2,
                'status' => 'active'
            ],
            [
                'step' => '03',
                'title' => 'Fabrikasi Baja Internal',
                'description' => 'Proses pemotongan material, perakitan, pengelasan, pengeboran, pengecatan, hingga quality control dilakukan di workshop dengan standar mutu industri.',
                'icon' => 'Cog6ToothIcon',
                'image_path' => 'https://images.unsplash.com/photo-1504328345606-18bbc8c9d7d1?auto=format&fit=crop&q=80&w=1200',
                'order' => 3,
                'status' => 'active'
            ],
            [
                'step' => '04',
                'title' => 'Mobilisasi & Ereksi Konstruksi',
                'description' => 'Seluruh komponen dikirim ke lokasi proyek kemudian dilakukan proses pemasangan struktur baja, alignment, finishing, serta commissioning sesuai standar keselamatan kerja.',
                'icon' => 'TruckIcon',
                'image_path' => 'https://images.unsplash.com/photo-1541888086225-f6740f9e81b8?auto=format&fit=crop&q=80&w=1200',
                'order' => 4,
                'status' => 'active'
            ],
        ];

        foreach ($processes as $process) {
            Process::create($process);
        }
    }
}
