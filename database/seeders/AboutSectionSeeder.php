<?php

namespace Database\Seeders;

use App\Models\AboutSection;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class AboutSectionSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::first();
        $adminId = $admin ? $admin->id : 1;

        Schema::disableForeignKeyConstraints();
        AboutSection::truncate();
        Schema::enableForeignKeyConstraints();

        AboutSection::create([
            'title' => 'MENGAPA MEMILIH KAMI',
            'short_description' => 'TENTANG KAMI',
            'detailed_description' => 'KOMITMEN KAMI UNTUK HASIL TERBAIK',
            'image_path' => 'https://images.unsplash.com/photo-1581094288338-2314dddb7eed?auto=format&fit=crop&q=80&w=1200',
            'updated_by' => $adminId,
        ]);
    }
}
