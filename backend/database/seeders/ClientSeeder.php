<?php

namespace Database\Seeders;

use App\Models\Client;
use Illuminate\Database\Seeder;

class ClientSeeder extends Seeder
{
    public function run(): void
    {
        // Datos determinísticos para verificar CRUD inicial y conexión.
        Client::query()->insert([
            [
                'first_name'    => 'Ana',
                'last_name'     => 'Rojas',
                'email'         => 'ana.rojas@fintech.local',
                'phone_number'  => '+56911112222',
                'date_of_birth' => '1994-06-18',
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
            [
                'first_name'    => 'Diego',
                'last_name'     => 'Mora',
                'email'         => 'diego.mora@fintech.local',
                'phone_number'  => '+56933334444',
                'date_of_birth' => '1988-11-03',
                'created_at'    => now(),
                'updated_at'    => now(),
            ],
        ]);
    }
}
