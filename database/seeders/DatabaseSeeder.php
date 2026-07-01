<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Setup Auth & Config
        $this->call([
            RolesAndPermissionsSeeder::class,
            UserSeeder::class,
            SettingSeeder::class,
        ]);

        // 2. Setup Static Layout Sections
        $this->call([
            HeroSectionSeeder::class,
            AboutSectionSeeder::class,
            ContactSeeder::class,
        ]);

        // 3. Setup Dynamic Content Sections
        $this->call([
            ServiceSeeder::class,
            WhyChooseUsSeeder::class,
            CompanyStatisticSeeder::class,
            ProcessSeeder::class,
            ProjectSeeder::class,
            ClientSeeder::class,
            TestimonialSeeder::class,
            FaqSeeder::class,
            TimelineSeeder::class,
            ArticleSeeder::class,
        ]);
    }
}
