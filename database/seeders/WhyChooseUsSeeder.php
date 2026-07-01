<?php

namespace Database\Seeders;

use App\Models\WhyChooseUs;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class WhyChooseUsSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        WhyChooseUs::truncate();
        Schema::enableForeignKeyConstraints();

        $whyUs = [
            [
                'title' => 'VISI',
                'description' => 'Menjadi perusahaan konstruksi dan fabrikasi terpercaya di Indonesia dengan standar kualitas internasional serta menjadi mitra industri yang inovatif, profesional, dan berkelanjutan.',
                'icon' => 'EyeIcon',
                'order' => 1,
                'status' => 'active'
            ],
            [
                'title' => 'MISI',
                'description' => 'Memberikan layanan konstruksi dan fabrikasi terbaik melalui tenaga profesional, teknologi modern, kualitas tinggi, keselamatan kerja, serta pelayanan yang cepat dan transparan.',
                'icon' => 'BoltIcon',
                'order' => 2,
                'status' => 'active'
            ],
        ];

        foreach ($whyUs as $item) {
            WhyChooseUs::create($item);
        }
    }
}
