<?php

namespace Database\Seeders;

use App\Models\Contact;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class ContactSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::first();
        $adminId = $admin ? $admin->id : 1;

        Schema::disableForeignKeyConstraints();
        Contact::truncate();
        Schema::enableForeignKeyConstraints();

        Contact::create([
            'company_name' => 'PT. Karya Karsa Nusantara',
            'email' => 'info@karyakarsa.co.id',
            'phone_number' => '+62 811 2345 6789',
            'address' => "Kawasan Industri Terpadu\nJl. Raya Industri No. 123 Blok C\nJakarta Timur, DKI Jakarta 13920",
            'google_maps_link' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d126938.83549666016!2d106.7824888!3d-6.1753924!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69f3e849e7b23d%3A0x64cf5152fe4c64b5!2sJakarta!5e0!3m2!1sen!2sid!4v1633000000000!5m2!1sen!2sid',
            'updated_by' => $adminId,
        ]);
    }
}
