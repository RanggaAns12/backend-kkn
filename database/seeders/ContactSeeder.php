<?php

namespace Database\Seeders;

use App\Models\Contact;
use App\Models\User;
use Illuminate\Database\Seeder;

class ContactSeeder extends Seeder
{
    public function run(): void
    {
        $adminId = User::first()->id;

        Contact::create([
            'company_name' => 'PT. Karya Karsa Nusantara',
            'email' => 'info@karyakarsa.co.id',
            'phone_number' => '+62 812 3456 7890',
            'address' => 'Gedung Karsa, Jl. Jend. Sudirman No. 123, Jakarta Pusat',
            'updated_by' => $adminId,
        ]);
    }
}
