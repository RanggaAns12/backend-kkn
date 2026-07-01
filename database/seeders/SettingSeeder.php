<?php

namespace Database\Seeders;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::first();
        $adminId = $admin ? $admin->id : 1;

        Schema::disableForeignKeyConstraints();
        Setting::truncate();
        Schema::enableForeignKeyConstraints();

        Setting::create([
            'website_name' => 'PT. Karya Karsa Nusantara',
            'logo_path' => '/assets/images/logo.png',
            'footer_text' => '© ' . date('Y') . ' PT. Karya Karsa Nusantara. Semua Hak Dilindungi. Industrial Construction & Fabrication Services.',
            'updated_by' => $adminId,
        ]);
    }
}
