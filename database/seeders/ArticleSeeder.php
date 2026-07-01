<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\ArticleCategory;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class ArticleSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::first();
        $adminId = $admin ? $admin->id : 1;

        Schema::disableForeignKeyConstraints();
        Article::truncate();
        ArticleCategory::truncate();
        Schema::enableForeignKeyConstraints();

        // Categories
        $categoriesData = [
            ['name' => 'Wawasan Konstruksi', 'description' => 'Tips, trik, dan wawasan teknis seputar dunia konstruksi bangunan industri.'],
            ['name' => 'K3 (Keselamatan Kerja)', 'description' => 'Prosedur keselamatan, protokol kerja, dan panduan Zero Accident.'],
            ['name' => 'Berita Perusahaan', 'description' => 'Pengumuman, rilis proyek terbaru, dan pencapaian PT. Karya Karsa Nusantara.'],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[$cat['name']] = ArticleCategory::create(array_merge($cat, [
                'slug' => Str::slug($cat['name']),
                'status' => 'active',
            ]));
        }

        $articles = [
            [
                'category_name' => 'Wawasan Konstruksi',
                'title' => 'Mengenal Baja H-Beam dan Keunggulannya untuk Konstruksi Gudang Besar',
                'thumbnail' => 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&q=80&w=800',
                'banner' => 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&q=80&w=1200',
                'excerpt' => 'Profil baja H-Beam menjadi primadona dalam konstruksi bentang lebar. Ketahui karakteristik dan keunggulannya dibandingkan beton bertulang.',
                'content' => '<p>Konstruksi baja bentang lebar sangat diminati untuk bangunan industri seperti pabrik dan gudang karena memberikan keleluasaan manuver kendaraan pengangkut barang. Salah satu profil baja yang paling banyak diandalkan adalah H-Beam. Berbentuk menyerupai huruf H, profil ini menawarkan kekakuan (stiffness) yang sangat tinggi.</p><p>Keunggulan utama H-Beam adalah kemampuannya mendistribusikan beban secara merata ke seluruh struktur bangunan, sehingga sangat aman digunakan sebagai tiang kolom utama maupun balok penyangga atap bentang lebar yang menahan hembusan angin kencang.</p>',
                'publish_date' => now()->subDays(2),
                'is_featured' => true,
                'reading_time' => 5,
                'views' => 145,
            ],
            [
                'category_name' => 'K3 (Keselamatan Kerja)',
                'title' => 'Pentingnya Menerapkan Standard K3 di Lingkungan Konstruksi Industri',
                'thumbnail' => 'https://images.unsplash.com/photo-1581094288338-2314dddb7eed?auto=format&fit=crop&q=80&w=800',
                'banner' => 'https://images.unsplash.com/photo-1581094288338-2314dddb7eed?auto=format&fit=crop&q=80&w=1200',
                'excerpt' => 'Keselamatan dan Kesehatan Kerja (K3) bukan hanya formalitas administratif, melainkan pondasi keberhasilan setiap proyek fisik.',
                'content' => '<p>Penerapan K3 secara disiplin di area konstruksi mampu menurunkan risiko kecelakaan fatal hingga 95%. Seluruh personil diwajibkan menggunakan alat pelindung diri (APD) standar seperti helm proyek, safety shoes berspesifikasi anti-paku, dan safety harness saat bekerja di ketinggian.</p><p>Di PT. Karya Karsa Nusantara, kami menetapkan kebijakan Zero Accident yang diimplementasikan melalui toolbox meeting harian dan audit peralatan secara berkala.</p>',
                'publish_date' => now()->subDays(5),
                'is_featured' => true,
                'reading_time' => 4,
                'views' => 210,
            ],
            [
                'category_name' => 'Berita Perusahaan',
                'title' => 'Penyelesaian Proyek Gudang Logistik Cikarang Lebih Cepat dari Target',
                'thumbnail' => 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&q=80&w=800',
                'banner' => 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d?auto=format&fit=crop&q=80&w=1200',
                'excerpt' => 'Kolaborasi tim dan strategi pre-fabrikasi berhasil mempercepat timeline pengerjaan proyek gudang berikat seluas 25.000 meter persegi.',
                'content' => '<p>Pada bulan lalu, kami berhasil melakukan proses Handover (BAST) untuk megaproyek Gudang Logistik Terpadu di Cikarang. Proyek ini rampung 14 hari lebih cepat dari jadwal Rencana Kerja (Kurva-S) yang telah disepakati sebelumnya.</p><p>Rahasia kecepatan kami terletak pada metode fabrikasi komponen baja di workshop internal yang dilakukan secara paralel saat pondasi di lapangan sedang dikerjakan. Begitu umur beton pondasi matang, tiang baja siap dipasang secara instan.</p>',
                'publish_date' => now()->subDays(10),
                'is_featured' => false,
                'reading_time' => 3,
                'views' => 85,
            ],
            [
                'category_name' => 'Wawasan Konstruksi',
                'title' => 'Mengenal Sandwich Panel: Solusi Dinding Pabrik Kedap Panas & Suara',
                'thumbnail' => 'https://images.unsplash.com/photo-1623912185292-0b73c4155b46?auto=format&fit=crop&q=80&w=800',
                'banner' => 'https://images.unsplash.com/photo-1623912185292-0b73c4155b46?auto=format&fit=crop&q=80&w=1200',
                'excerpt' => 'Material EPS Sandwich Panel kini menjadi standar emas untuk cladding bangunan industri. Ini alasan mengapa Anda harus menggunakannya.',
                'content' => '<p>Sandwich Panel terdiri dari dua lembar plat zincalume (kulit luar) yang mengapit lapisan inti isolasi, seperti EPS (Expanded Polystyrene) atau PU (Polyurethane). Material ini memiliki bobot yang ringan namun sangat efektif memblokir suhu panas dari luar.</p><p>Penggunaan Sandwich panel pada dinding dan atap pabrik mampu menekan konsumsi listrik AC (Air Conditioner) hingga 40%, serta meredam kebisingan mesin pabrik dari dalam.</p>',
                'publish_date' => now()->subDays(15),
                'is_featured' => false,
                'reading_time' => 6,
                'views' => 300,
            ],
            [
                'category_name' => 'K3 (Keselamatan Kerja)',
                'title' => 'Panduan Penggunaan Safety Harness Saat Ereksi Konstruksi Baja',
                'thumbnail' => 'https://images.unsplash.com/photo-1542459952-ec06f6e3c031?auto=format&fit=crop&q=80&w=800',
                'banner' => 'https://images.unsplash.com/photo-1542459952-ec06f6e3c031?auto=format&fit=crop&q=80&w=1200',
                'excerpt' => 'Kesalahan kecil dalam mengaitkan lanyard dapat berakibat fatal. Berikut prosedur pemakaian full-body harness yang benar.',
                'content' => '<p>Bekerja di ketinggian saat memasang sambungan (joint) baja struktur sangat berisiko. Undang-undang Keselamatan Kerja mewajibkan pemakaian Full-Body Harness dengan double lanyard untuk memastikan pekerja selalu terkait di struktur yang kokoh (minimal satu hook terkait saat berpindah posisi).</p>',
                'publish_date' => now()->subDays(20),
                'is_featured' => false,
                'reading_time' => 4,
                'views' => 110,
            ],
            [
                'category_name' => 'Wawasan Konstruksi',
                'title' => 'Perbedaan Konstruksi Baja Konvensional vs PEB (Pre-Engineered Building)',
                'thumbnail' => 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&q=80&w=800',
                'banner' => 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&q=80&w=1200',
                'excerpt' => 'Teknologi PEB menawarkan efisiensi berat baja tanpa mengurangi kekuatan struktur. Pelajari konsep PEB lebih dalam.',
                'content' => '<p>Pre-Engineered Building (PEB) adalah bangunan baja di mana desainnya dikustomisasi secara presisi oleh software komputer, menghasilkan bentuk balok yang menipis (tapered) di area yang momen-nya kecil. Berbeda dengan profil baja konvensional (seperti WF standar) yang ukurannya sama dari ujung ke ujung.</p>',
                'publish_date' => now()->subDays(25),
                'is_featured' => true,
                'reading_time' => 5,
                'views' => 280,
            ],
            [
                'category_name' => 'Wawasan Konstruksi',
                'title' => 'Manfaat Melakukan Soil Test Sebelum Membangun Gudang',
                'thumbnail' => 'https://images.unsplash.com/photo-1574513682974-9bbf3d6cb481?auto=format&fit=crop&q=80&w=800',
                'banner' => 'https://images.unsplash.com/photo-1574513682974-9bbf3d6cb481?auto=format&fit=crop&q=80&w=1200',
                'excerpt' => 'Sondir dan Boring Test adalah fase awal paling krusial. Hindari risiko penurunan pondasi secara tak merata (differential settlement).',
                'content' => '<p>Sebelum arsitek dan insinyur merancang pondasi baja, data kedalaman tanah keras (sondir/boring) sangat dibutuhkan. Hal ini menentukan apakah bangunan cukup menggunakan pondasi telapak (footplate), atau harus dipancang menggunakan tiang pancang (spun pile) / pondasi bor (bored pile).</p>',
                'publish_date' => now()->subDays(30),
                'is_featured' => false,
                'reading_time' => 3,
                'views' => 95,
            ],
            [
                'category_name' => 'Berita Perusahaan',
                'title' => 'Pembaruan ISO 9001:2015 Sistem Manajemen Mutu Perusahaan',
                'thumbnail' => 'https://images.unsplash.com/photo-1616423641403-1250326090c2?auto=format&fit=crop&q=80&w=800',
                'banner' => 'https://images.unsplash.com/photo-1616423641403-1250326090c2?auto=format&fit=crop&q=80&w=1200',
                'excerpt' => 'PT. Karya Karsa Nusantara kembali lolos audit surveillance ISO 9001 tanpa temuan kritikal (minor maupun major).',
                'content' => '<p>Konsistensi adalah kunci kualitas. Kami berkomitmen menjalankan setiap proses administrasi, engineering, pengadaan (procurement), dan konstruksi (EPC) dengan panduan SOP internasional ISO 9001:2015. Hal ini meyakinkan klien-klien korporat kami bahwa output pekerjaan akan selalu terjaga standarnya.</p>',
                'publish_date' => now()->subDays(35),
                'is_featured' => false,
                'reading_time' => 4,
                'views' => 125,
            ],
            [
                'category_name' => 'Wawasan Konstruksi',
                'title' => 'Cara Mencegah Karat (Korosi) pada Konstruksi Pabrik Kimia',
                'thumbnail' => 'https://images.unsplash.com/photo-1513828760659-c19abb3074c6?auto=format&fit=crop&q=80&w=800',
                'banner' => 'https://images.unsplash.com/photo-1513828760659-c19abb3074c6?auto=format&fit=crop&q=80&w=1200',
                'excerpt' => 'Kondisi udara yang mengandung zat kimia sangat korosif. Penggunaan cat epoxy saja terkadang tidak cukup.',
                'content' => '<p>Pada industri pengolahan bahan kimia, baja struktur rawan termakan oksidasi. Solusi utamanya adalah menggunakan proteksi pelapisan zinc cair panas (Hot-Dip Galvanizing) yang menutupi pori-pori baja. Jika harus menggunakan cat basah, sistem pelapisan tiga lapis (Primer, Intermediate, Polyurethane Top Coat) wajib diterapkan.</p>',
                'publish_date' => now()->subDays(40),
                'is_featured' => false,
                'reading_time' => 6,
                'views' => 160,
            ],
            [
                'category_name' => 'K3 (Keselamatan Kerja)',
                'title' => 'Menghadapi Cuaca Ekstrem Saat Ereksi Baja di Lapangan',
                'thumbnail' => 'https://images.unsplash.com/photo-1596701832049-5fbf9f43f11d?auto=format&fit=crop&q=80&w=800',
                'banner' => 'https://images.unsplash.com/photo-1596701832049-5fbf9f43f11d?auto=format&fit=crop&q=80&w=1200',
                'excerpt' => 'Hujan deras dan angin kencang adalah musuh utama dalam instalasi baja dengan crane. Bagaimana kami mengelolanya?',
                'content' => '<p>Sesuai protokol cuaca (weather protocol) kami, seluruh aktivitas pengangkatan berat (heavy lifting) menggunakan mobile crane harus segera dihentikan ketika kecepatan angin (wind speed) melebihi ambang batas aman. Operator crane selalu memantau anemometer yang terpasang pada boom crane untuk memvalidasi keamanan operasi.</p>',
                'publish_date' => now()->subDays(45),
                'is_featured' => false,
                'reading_time' => 4,
                'views' => 100,
            ],
        ];

        foreach ($articles as $art) {
            $catId = $categories[$art['category_name']]->id;
            unset($art['category_name']); // hapus key kategori dari array
            
            Article::create(array_merge($art, [
                'category_id' => $catId,
                'slug' => Str::slug($art['title']),
                'author_id' => $adminId,
                'status' => 'published',
            ]));
        }
    }
}
