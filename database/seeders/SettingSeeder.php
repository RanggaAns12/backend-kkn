<?php

namespace Database\Seeders;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $adminId = User::first()->id;

        Setting::create([
            'website_name' => 'PT. Karya Karsa Nusantara',
            'footer_text' => '© 2026 PT. Karya Karsa Nusantara. Semua Hak Dilindungi.',
            'updated_by' => $adminId,
        ]);
    }
}
