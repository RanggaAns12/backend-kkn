<?php

namespace Database\Seeders;

use App\Models\HeroSection;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class HeroSectionSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::first();
        $adminId = $admin ? $admin->id : 1;

        Schema::disableForeignKeyConstraints();
        HeroSection::truncate();
        Schema::enableForeignKeyConstraints();

        HeroSection::create([
            'headline' => 'KONSTRUKSI PABRIKASI & RENOVASI INDUSTRI',
            'headline_highlight' => 'RENOVASI',
            'sub_headline' => 'SOLUSI TERINTEGRASI BERSTANDAR INTERNASIONAL',
            'description' => 'Kami menyediakan layanan konstruksi baja, fabrikasi, dan renovasi dengan standar kualitas tinggi, tepat waktu, dan sesuai kebutuhan industri Anda.',
            'button_text' => 'Konsultasi Gratis',
            'button_link' => '/contact',
            'button_secondary_text' => 'Lihat Proyek',
            'button_secondary_link' => '/projects',
            'features' => [
                [
                    'title' => 'Kualitas Terjamin',
                    'description' => 'Material terbaik standar mutu tinggi.',
                    'icon' => 'ShieldCheckIcon',
                ],
                [
                    'title' => 'Tepat Waktu',
                    'description' => 'Perencanaan matang, eksekusi jadwal.',
                    'icon' => 'ClockIcon',
                ],
                [
                    'title' => 'Tim Profesional',
                    'description' => 'Tim ahli profesional di bidangnya.',
                    'icon' => 'CheckBadgeIcon',
                ],
            ],
            'image_path' => 'https://images.unsplash.com/photo-1541888086225-f6740f9e81b8?auto=format&fit=crop&q=80&w=1920',
            'video_path' => '/video/section-bg.mp4',
            'is_active' => true,
            'updated_by' => $adminId,
        ]);
        
        \Illuminate\Support\Facades\Cache::forget('hero_sections_active');
    }
}
