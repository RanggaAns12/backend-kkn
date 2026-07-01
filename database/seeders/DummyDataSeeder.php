<?php

namespace Database\Seeders;

use App\Models\AboutSection;
use App\Models\Article;
use App\Models\ArticleCategory;
use App\Models\Client;
use App\Models\CompanyStatistic;
use App\Models\Contact;
use App\Models\Faq;
use App\Models\HeroSection;
use App\Models\Process;
use App\Models\Project;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Testimonial;
use App\Models\Timeline;
use App\Models\User;
use App\Models\WhyChooseUs;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Schema;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::first();
        if (!$admin) {
            $admin = User::create([
                'name' => 'Super Admin',
                'username' => 'admin',
                'password' => bcrypt('password123'),
            ]);
        }
        $adminId = $admin->id;

        // Clear existing tables
        Schema::disableForeignKeyConstraints();
        Setting::truncate();
        HeroSection::truncate();
        AboutSection::truncate();
        Contact::truncate();
        Service::truncate();
        Project::truncate();
        WhyChooseUs::truncate();
        CompanyStatistic::truncate();
        Process::truncate();
        Client::truncate();
        Testimonial::truncate();
        Faq::truncate();
        Timeline::truncate();
        Article::truncate();
        ArticleCategory::truncate();
        Schema::enableForeignKeyConstraints();

        // 1. Setting (Global)
        Setting::create([
            'website_name' => 'PT. Karya Karsa Nusantara',
            'logo_path' => '/assets/images/logo.png',
            'footer_text' => '© 2026 PT. Karya Karsa Nusantara. Semua Hak Dilindungi.',
            'updated_by' => $adminId,
        ]);

        // 4. Contact (Global)
        Contact::create([
            'company_name' => 'PT. Karya Karsa Nusantara',
            'email' => 'info@konstruksiindustri.com',
            'phone_number' => '0812 3456 7890',
            'address' => 'Jl. Industri Raya No. 123, Jakarta, Indonesia',
            'google_maps_link' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126938.83549666016!2d106.7824888!3d-6.1753924!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f3e849e7b23d%3A0x64cf5152fe4c64b5!2sJakarta!5e0!3m2!1sen!2sid!4v1633000000000!5m2!1sen!2sid',
            'updated_by' => $adminId,
        ]);

        // 14. Article Categories (Global)
        $cat = ArticleCategory::create([
            'name' => 'Industri & Konstruksi',
            'slug' => 'industri-konstruksi',
            'description' => 'Berita dan tips terkini seputar dunia konstruksi baja industrial.',
            'status' => 'active',
        ]);

        $themes = ['fabrikasi', 'renovasi'];

        foreach ($themes as $theme) {
            $isReno = $theme === 'renovasi';

            // 2. Hero Section
            HeroSection::create([
                'theme' => $theme,
                'headline' => $isReno ? 'LAYANAN RENOVASI BANGUNAN & RUMAH' : 'KONSTRUKSI PABRIKASI & RENOVASI INDUSTRI',
                'headline_highlight' => 'RENOVASI',
                'sub_headline' => $isReno ? 'SOLUSI PERBAIKAN BANGUNAN PROFESIONAL' : 'SOLUSI TERINTEGRASI BERSTANDAR INTERNASIONAL',
                'description' => $isReno ? 'Kami menyediakan jasa renovasi rumah, perbaikan struktural, dan peningkatan estetika hunian maupun fasilitas komersial.' : 'Kami menyediakan layanan konstruksi baja, fabrikasi, dan renovasi dengan standar kualitas tinggi, tepat waktu, dan sesuai kebutuhan industri Anda.',
                'button_text' => 'Konsultasi Gratis',
                'button_link' => '/contact',
                'button_secondary_text' => 'Lihat Proyek',
                'button_secondary_link' => '/projects',
                'features' => [
                    ['title' => 'Kualitas Terjamin', 'description' => 'Material terbaik standar mutu tinggi.', 'icon' => 'ShieldCheckIcon'],
                    ['title' => 'Tepat Waktu', 'description' => 'Perencanaan matang, eksekusi jadwal.', 'icon' => 'ClockIcon'],
                    ['title' => 'Tim Profesional', 'description' => 'Tim ahli profesional di bidangnya.', 'icon' => 'CheckBadgeIcon'],
                ],
                'image_path' => $isReno ? 'https://images.unsplash.com/photo-1581094794329-c8112a89af12?auto=format&fit=crop&q=80&w=1920' : 'https://images.unsplash.com/photo-1541888086225-f6740f9e81b8?auto=format&fit=crop&q=80&w=1920',
                'video_path' => '/video/section-bg.mp4',
                'is_active' => true,
                'updated_by' => $adminId,
            ]);

            // 3. About Section
            AboutSection::create([
                'theme' => $theme,
                'title' => 'MENGAPA MEMILIH KAMI',
                'short_description' => 'KOMITMEN KAMI UNTUK HASIL TERBAIK',
                'detailed_description' => $isReno ? 'Kami adalah spesialis renovasi bangunan terpercaya Anda dengan fokus pada kualitas tinggi dan kepatuhan jadwal.' : 'Kami adalah mitra konstruksi terpercaya Anda dengan fokus pada kualitas tinggi, kepatuhan jadwal, dan solusi industrial terintegrasi.',
                'image_path' => $isReno ? 'https://images.unsplash.com/photo-1581094794329-c8112a89af12?auto=format&fit=crop&q=80&w=1200' : 'https://images.unsplash.com/photo-1581094288338-2314dddb7eed?auto=format&fit=crop&q=80&w=1200',
                'updated_by' => $adminId,
            ]);

            // 5. Services
            $srvs = $isReno ? [
                ['title' => 'RENOVASI GEDUNG', 'short_description' => 'Renovasi bangunan industrial maupun komersial untuk fungsi yang lebih optimal.', 'detailed_description' => 'Layanan peremajaan struktur, perluasan area kerja, dan modifikasi tata letak bangunan.', 'icon_or_image_path' => 'renovation-icon'],
                ['title' => 'INTERIOR RUMAH', 'short_description' => 'Desain dan pengerjaan interior rumah idaman.', 'detailed_description' => 'Kami mengerjakan interior ruangan Anda agar estetik dan fungsional.', 'icon_or_image_path' => 'home-icon'],
            ] : [
                ['title' => 'KONSTRUKSI BAJA', 'short_description' => 'Pembangunan struktur baja untuk pabrik, gudang.', 'detailed_description' => 'Kami menyediakan layanan perancangan dan pembangunan struktur baja industrial dengan presisi tinggi.', 'icon_or_image_path' => 'steel-icon'],
                ['title' => 'FABRIKASI', 'short_description' => 'Layanan fabrikasi baja presisi tinggi.', 'detailed_description' => 'Proses fabrikasi logam kami mencakup pemotongan, pembengkokan, pengelasan.', 'icon_or_image_path' => 'welding-icon'],
            ];

            foreach ($srvs as $srv) {
                Service::create(array_merge($srv, ['theme' => $theme, 'slug' => Str::slug($srv['title'] . '-' . $theme), 'created_by' => $adminId, 'is_active' => true]));
            }

            // 6. Projects
            Project::create([
                'theme' => $theme,
                'name' => $isReno ? 'RENOVASI KANTOR PUSAT' : 'KONSTRUKSI PABRIK BAJA',
                'slug' => Str::slug($isReno ? 'RENOVASI KANTOR PUSAT' . '-' . $theme : 'KONSTRUKSI PABRIK BAJA' . '-' . $theme),
                'category' => $isReno ? 'Fasilitas Komersial' : 'Struktur Baja',
                'thumbnail' => $isReno ? 'https://images.unsplash.com/photo-1513828760659-c19abb3074c6?auto=format&fit=crop&q=80&w=800' : 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&q=80&w=800',
                'location' => 'Kawasan Industri Cikarang',
                'client' => 'PT. XYZ Nusantara',
                'date' => '2025-10-15',
                'description' => 'Proyek pembangunan/renovasi dengan standar keamanan tinggi.',
                'is_featured' => true,
                'status' => 'published',
            ]);

            // 7. Why Choose Us
            WhyChooseUs::create(['theme' => $theme, 'title' => 'Pendekatan profesional', 'description' => 'Selalu mendengarkan klien.', 'icon' => 'check', 'order' => 1, 'status' => 'active']);

            // 8. Statistics
            CompanyStatistic::create(['theme' => $theme, 'title' => 'Project Selesai', 'value' => $isReno ? '50+' : '250+', 'icon' => 'building', 'order' => 1, 'status' => 'active']);

            // 9. Process
            Process::create(['theme' => $theme, 'step' => '01', 'title' => 'Konsultasi Awal', 'description' => 'Mendiskusikan kebutuhan.', 'icon' => 'chat', 'order' => 1, 'status' => 'active']);

            // 10. Clients
            Client::create(['theme' => $theme, 'name' => 'Wika', 'logo' => 'https://images.unsplash.com/photo-1614680376739-414d95ff43df?auto=format&fit=crop&q=80&w=300', 'website' => 'https://www.wika.co.id', 'order' => 1, 'status' => 'active']);

            // 11. Testimonials
            Testimonial::create(['theme' => $theme, 'name' => 'Budi Santoso', 'position' => 'Direktur Operasional', 'company' => 'PT. Logistik', 'photo' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=crop&q=80&w=150', 'rating' => 5, 'comment' => 'Pekerjaan sangat presisi dan cepat.', 'order' => 1, 'status' => 'active']);

            // 12. Faqs
            Faq::create(['theme' => $theme, 'question' => 'Berapa lama garansi?', 'answer' => 'Garansi pemeliharaan 3-6 bulan.', 'order' => 1, 'status' => 'active']);

            // 13. Timelines
            Timeline::create(['theme' => $theme, 'year' => '2023', 'title' => 'Sertifikasi ISO', 'description' => 'Mendapatkan ISO.', 'status' => 'active']);

            // 15. Articles
            Article::create([
                'theme' => $theme,
                'title' => $isReno ? 'Panduan Renovasi Rumah Minimalis' : 'Panduan Memilih Struktur Baja',
                'slug' => Str::slug($isReno ? 'Panduan Renovasi Rumah Minimalis' . '-' . $theme : 'Panduan Memilih Struktur Baja' . '-' . $theme),
                'thumbnail' => $isReno ? 'https://images.unsplash.com/photo-1513828760659-c19abb3074c6?auto=format&fit=crop&q=80&w=800' : 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&q=80&w=800',
                'banner' => 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&q=80&w=1200',
                'excerpt' => 'Artikel bermanfaat untuk wawasan industri Anda.',
                'content' => '<p>Konten artikel...</p>',
                'publish_date' => now(),
                'is_featured' => true,
                'reading_time' => 5,
                'views' => 120,
                'category_id' => $cat->id,
                'author_id' => $adminId,
                'status' => 'active',
            ]);
        }
    }
}
