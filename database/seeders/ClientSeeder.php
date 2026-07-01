<?php

namespace Database\Seeders;

use App\Models\Client;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class ClientSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        Client::truncate();
        Schema::enableForeignKeyConstraints();

        $clients = [
            ['name' => 'PT. Pertamina Persero', 'logo' => 'https://images.unsplash.com/photo-1614680376593-902f74fa0d41?auto=format&fit=crop&q=80&w=300', 'website' => 'https://www.pertamina.com', 'order' => 1],
            ['name' => 'WIKA Konstruksi', 'logo' => 'https://images.unsplash.com/photo-1614680376739-414d95ff43df?auto=format&fit=crop&q=80&w=300', 'website' => 'https://www.wika.co.id', 'order' => 2],
            ['name' => 'PT. Adhi Karya (Persero)', 'logo' => 'https://images.unsplash.com/photo-1611162617213-7d7a39e9b1d7?auto=format&fit=crop&q=80&w=300', 'website' => 'https://www.adhi.co.id', 'order' => 3],
            ['name' => 'Waskita Karya', 'logo' => 'https://images.unsplash.com/photo-1611162616305-c69b3fa7fbe0?auto=format&fit=crop&q=80&w=300', 'website' => 'https://www.waskita.co.id', 'order' => 4],
            ['name' => 'Gudang Garam Tbk.', 'logo' => 'https://images.unsplash.com/photo-1614680376573-3e4e1202bc9d?auto=format&fit=crop&q=80&w=300', 'website' => null, 'order' => 5],
            ['name' => 'PT. Unilever Indonesia', 'logo' => 'https://images.unsplash.com/photo-1614680376408-81e91ffe3db7?auto=format&fit=crop&q=80&w=300', 'website' => 'https://www.unilever.co.id', 'order' => 6],
            ['name' => 'Toyota Motor Manufacturing', 'logo' => 'https://images.unsplash.com/photo-1614680376573-3e4e1202bc9d?auto=format&fit=crop&q=80&w=300', 'website' => null, 'order' => 7],
            ['name' => 'PT. Indofood Sukses Makmur', 'logo' => 'https://images.unsplash.com/photo-1614680376593-902f74fa0d41?auto=format&fit=crop&q=80&w=300', 'website' => null, 'order' => 8],
            ['name' => 'Semen Indonesia', 'logo' => 'https://images.unsplash.com/photo-1611162617213-7d7a39e9b1d7?auto=format&fit=crop&q=80&w=300', 'website' => null, 'order' => 9],
            ['name' => 'Krakatau Steel', 'logo' => 'https://images.unsplash.com/photo-1614680376739-414d95ff43df?auto=format&fit=crop&q=80&w=300', 'website' => null, 'order' => 10],
            ['name' => 'Pupuk Kaltim', 'logo' => 'https://images.unsplash.com/photo-1611162616305-c69b3fa7fbe0?auto=format&fit=crop&q=80&w=300', 'website' => null, 'order' => 11],
            ['name' => 'Freeport Indonesia', 'logo' => 'https://images.unsplash.com/photo-1614680376408-81e91ffe3db7?auto=format&fit=crop&q=80&w=300', 'website' => null, 'order' => 12],
            ['name' => 'Sinar Mas Group', 'logo' => 'https://images.unsplash.com/photo-1614680376573-3e4e1202bc9d?auto=format&fit=crop&q=80&w=300', 'website' => null, 'order' => 13],
            ['name' => 'Astra Agro Lestari', 'logo' => 'https://images.unsplash.com/photo-1614680376593-902f74fa0d41?auto=format&fit=crop&q=80&w=300', 'website' => null, 'order' => 14],
            ['name' => 'Nestle Indonesia', 'logo' => 'https://images.unsplash.com/photo-1611162617213-7d7a39e9b1d7?auto=format&fit=crop&q=80&w=300', 'website' => null, 'order' => 15],
        ];

        foreach ($clients as $client) {
            Client::create(array_merge($client, ['status' => 'active']));
        }
    }
}
