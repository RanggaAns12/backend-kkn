<?php

namespace Database\Seeders;

use App\Models\Faq;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class FaqSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        Faq::truncate();
        Schema::enableForeignKeyConstraints();

        $faqs = [
            [
                'question' => 'Apakah melayani proyek fabrikasi di luar Pulau Jawa?',
                'answer' => 'Ya. Kami melayani proyek konstruksi dan fabrikasi baja di seluruh Indonesia, termasuk Sumatera, Kalimantan, Sulawesi, Bali, Nusa Tenggara, Maluku, hingga Papua dengan dukungan tim mobilisasi yang berpengalaman.',
                'order' => 1,
            ],
            [
                'question' => 'Berapa lama garansi pekerjaan konstruksi?',
                'answer' => 'Kami memberikan garansi sesuai jenis pekerjaan dan ruang lingkup proyek. Seluruh pekerjaan mengikuti standar mutu perusahaan serta prosedur quality control yang ketat.',
                'order' => 2,
            ],
            [
                'question' => 'Material baja apa yang digunakan?',
                'answer' => 'Kami menggunakan material baja bersertifikasi SNI maupun standar internasional sesuai spesifikasi proyek dan kebutuhan engineering.',
                'order' => 3,
            ],
            [
                'question' => 'Apakah perusahaan dapat membantu desain dari awal?',
                'answer' => 'Ya. Tim engineering kami dapat membantu mulai dari konsultasi, perencanaan, shop drawing, hingga desain struktur secara lengkap.',
                'order' => 4,
            ],
            [
                'question' => 'Bagaimana sistem perlindungan korosi yang digunakan?',
                'answer' => 'Kami menerapkan berbagai metode perlindungan seperti hot dip galvanizing, epoxy coating, zinc rich primer, maupun sistem coating industri lainnya sesuai kebutuhan proyek.',
                'order' => 5,
            ]
        ];

        foreach ($faqs as $faq) {
            Faq::create(array_merge($faq, ['status' => 'active']));
        }
    }
}
