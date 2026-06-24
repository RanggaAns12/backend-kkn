<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AboutSection;
use App\Models\User;

class AboutSectionSeeder extends Seeder
{
    public function run(): void
    {
        $adminId = User::first()->id;

        AboutSection::create([
            'title' => 'Tentang Karya Karsa Nusantara',
            'short_description' => 'Kami adalah perusahaan berdedikasi tinggi yang fokus pada inovasi digital dan pembangunan teknologi berkelanjutan.',
            'detailed_description' => 'PT. Karya Karsa Nusantara didirikan dengan komitmen kuat untuk menjadi penggerak utama dalam transformasi digital di Indonesia. Kami menggabungkan talenta terbaik dengan teknologi mutakhir untuk menghasilkan karya-karya yang berdampak positif bagi masyarakat luas dan klien kami.',
            'updated_by' => $adminId,
        ]);
    }
}