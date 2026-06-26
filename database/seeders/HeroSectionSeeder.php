<?php

namespace Database\Seeders;

use App\Models\HeroSection;
use App\Models\User;
use Illuminate\Database\Seeder;

class HeroSectionSeeder extends Seeder
{
    public function run(): void
    {
        $adminId = User::first()->id;

        HeroSection::create([
            'headline' => 'Membangun Inovasi, Mewujudkan Visi Nusantara',
            'sub_headline' => 'Kami hadir sebagai mitra strategis untuk solusi bisnis dan teknologi Anda yang terdepan dan terpercaya.',
            'is_active' => true,
            'updated_by' => $adminId,
        ]);
    }
}
