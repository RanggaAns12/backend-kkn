<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        Testimonial::truncate();
        Schema::enableForeignKeyConstraints();

        $testimonials = [
            [
                'name' => 'Budi Santoso',
                'position' => 'Direktur Operasional',
                'company' => 'PT. Logistik Bersama',
                'photo' => 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=crop&q=80&w=150',
                'rating' => '5',
                'comment' => 'Pembangunan gudang selesai 2 minggu lebih cepat dari jadwal. Kualitas las pada struktur baja sangat rapi dan presisi.',
                'order' => 1,
            ],
            [
                'name' => 'Hendra Wijaya',
                'position' => 'Project Manager',
                'company' => 'PT. Fast Manufacturing',
                'photo' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&q=80&w=150',
                'rating' => '5',
                'comment' => 'Tim lapangan sangat memperhatikan aspek K3. Selama proyek berlangsung tidak terjadi kecelakaan kerja sama sekali (Zero Accident).',
                'order' => 2,
            ],
            [
                'name' => 'Reza Pahlevi',
                'position' => 'Chief Engineer',
                'company' => 'PT. Energi Nasional',
                'photo' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&q=80&w=150',
                'rating' => '5',
                'comment' => 'Analisis struktural dan perhitungan beban yang dilakukan tim engineering sangat detail. Kami sangat puas dengan hasil renovasi fasilitas kami.',
                'order' => 3,
            ],
            [
                'name' => 'Anita Wulandari',
                'position' => 'Procurement Head',
                'company' => 'PT. Agro Makmur',
                'photo' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&q=80&w=150',
                'rating' => '4',
                'comment' => 'RAB sangat transparan. Tidak ada hidden cost selama proses pembangunan fabrikasi sawit. Rekomendasi vendor terbaik di kelasnya.',
                'order' => 4,
            ],
            [
                'name' => 'Andi Hermansyah',
                'position' => 'Direktur Utama',
                'company' => 'PT. Maritim Seafood',
                'photo' => 'https://images.unsplash.com/photo-1560250097-0b93528c311a?auto=format&fit=crop&q=80&w=150',
                'rating' => '5',
                'comment' => 'Pekerjaan cold storage sangat masif dan menantang, tapi mereka mampu menghandle instalasi insulasi sandwich panel dengan sangat rapat dan rapi.',
                'order' => 5,
            ],
            [
                'name' => 'Sinta Purnamasari',
                'position' => 'General Manager',
                'company' => 'PT. Tekstil Indah Makmur',
                'photo' => 'https://images.unsplash.com/photo-1580489944761-15a19d654956?auto=format&fit=crop&q=80&w=150',
                'rating' => '5',
                'comment' => 'Proses perluasan pabrik dilakukan tanpa mengganggu ritme produksi di lantai bawah. Koordinasi lapangan luar biasa profesional.',
                'order' => 6,
            ],
            [
                'name' => 'Hasanudin',
                'position' => 'Facility Manager',
                'company' => 'Bandara Internasional Kertajati',
                'photo' => 'https://images.unsplash.com/photo-1519085360753-af0119f7cbe7?auto=format&fit=crop&q=80&w=150',
                'rating' => '5',
                'comment' => 'Hangar pesawat berhasil didirikan dengan bentang bebas 80 meter. Struktur melengkung dikerjakan dengan tingkat presisi mm.',
                'order' => 7,
            ],
            [
                'name' => 'David Kusuma',
                'position' => 'Plant Manager',
                'company' => 'PT. Auto Komponen Utama',
                'photo' => 'https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?auto=format&fit=crop&q=80&w=150',
                'rating' => '4',
                'comment' => 'Komunikasi sangat baik. Desain mezzanine pabrik kuat menahan getaran mesin CNC. Kami akan menggunakan jasa KKN lagi untuk next phase.',
                'order' => 8,
            ],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::create(array_merge($testimonial, ['status' => 'active']));
        }
    }
}
