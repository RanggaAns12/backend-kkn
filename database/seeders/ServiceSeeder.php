<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::first();
        $adminId = $admin ? $admin->id : 1;

        Schema::disableForeignKeyConstraints();
        Service::truncate();
        Schema::enableForeignKeyConstraints();

        $services = [
            [
                'title' => 'Welding',
                'short_description' => 'Layanan pengelasan profesional untuk konstruksi baja, fabrikasi, dan pekerjaan industri menggunakan standar keselamatan tinggi.',
                'detailed_description' => 'Kami menyediakan tenaga welder bersertifikat dengan berbagai spesialisasi pengelasan, siap menangani fabrikasi struktur baja kompleks, pemeliharaan plant, maupun penyambungan perpipaan tekanan tinggi.',
                'icon_or_image_path' => null,
                'image_path' => 'https://images.unsplash.com/photo-1504917595217-d4dc5ebe6122?q=80&w=1600&auto=format&fit=crop',
                'icon_name' => 'FireIcon',
                'is_active' => true,
            ],
            [
                'title' => 'Pabrikasi',
                'short_description' => 'Pembuatan berbagai komponen baja dan logam dengan teknologi modern, presisi tinggi, dan kualitas terbaik.',
                'detailed_description' => 'Fasilitas pabrikasi kami dilengkapi mesin mutakhir untuk proses potong, tekuk, dan las komponen struktural berskala masif, memastikan akurasi ukuran sebelum dikirim ke lokasi proyek.',
                'icon_or_image_path' => null,
                'image_path' => 'https://images.unsplash.com/photo-1518709268805-4e9042af9f23?q=80&w=1600&auto=format&fit=crop',
                'icon_name' => 'Cog6ToothIcon',
                'is_active' => true,
            ],
            [
                'title' => 'Renovasi Industri',
                'short_description' => 'Renovasi fasilitas industri, gudang, workshop, serta peningkatan area produksi agar lebih efisien dan modern.',
                'detailed_description' => 'Meremajakan aset pabrik Anda mulai dari penguatan struktur, penggantian atap bentang lebar, hingga re-layout area produksi tanpa mengganggu aktivitas operasional pabrik yang berjalan.',
                'icon_or_image_path' => null,
                'image_path' => 'https://images.unsplash.com/photo-1581092580497-e0d23cbdf1dc?q=80&w=1600&auto=format&fit=crop',
                'icon_name' => 'WrenchScrewdriverIcon',
                'is_active' => true,
            ],
            [
                'title' => 'Isolasi',
                'short_description' => 'Jasa isolasi panas, dingin, acoustic, perpipaan, tangki, boiler, dan sistem industri menggunakan material berkualitas.',
                'detailed_description' => 'Pemasangan lapisan isolasi (thermal/acoustic) pada jalur pemipaan maupun bejana tekan industri, secara drastis menekan rugi-rugi energi (heat loss) dan menjaga suhu operasional tetap stabil.',
                'icon_or_image_path' => null,
                'image_path' => 'https://images.unsplash.com/photo-1565039537233-a3b0ccbb02a8?q=80&w=1600&auto=format&fit=crop',
                'icon_name' => 'ShieldCheckIcon',
                'is_active' => true,
            ],
            [
                'title' => 'Konstruksi Baja',
                'short_description' => 'Pembangunan struktur baja untuk pabrik, gudang, workshop, hanggar, dan berbagai proyek industri.',
                'detailed_description' => 'Layanan end-to-end pendirian rangka baja struktural berat untuk bangunan bentang lebar, menggunakan material SNI berkualitas tinggi yang didesain tangguh menahan beban mati dan beban dinamis ekstrim.',
                'icon_or_image_path' => null,
                'image_path' => 'https://images.unsplash.com/photo-1503387762-592deb58ef4e?q=80&w=1600&auto=format&fit=crop',
                'icon_name' => 'BuildingOffice2Icon',
                'is_active' => true,
            ],
            [
                'title' => 'Perencanaan & Desain',
                'short_description' => 'Perencanaan engineering, shop drawing, gambar kerja, desain struktur, serta konsultasi teknis sebelum pembangunan.',
                'detailed_description' => 'Dukungan penuh dari tim insinyur dan drafter kami untuk melakukan kalkulasi SAP2000, memproduksi shop drawing CAD/BIM yang akurat, sehingga meminimalisir deviasi desain dengan aktualisasi lapangan.',
                'icon_or_image_path' => null,
                'image_path' => 'https://images.unsplash.com/photo-1503694978374-8a2fa686963a?q=80&w=1600&auto=format&fit=crop',
                'icon_name' => 'ClipboardDocumentListIcon',
                'is_active' => true,
            ],
        ];

        foreach ($services as $srv) {
            Service::create(array_merge($srv, [
                'slug' => Str::slug($srv['title']),
                'created_by' => $adminId,
            ]));
        }
    }
}
