<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Firme;

class FiremeSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['nom' => 'Bayer', 'pays' => 'Allemagne'],
            ['nom' => 'Ceva', 'pays' => 'France'],
            ['nom' => 'Merial', 'pays' => 'États-Unis'],
        ] as $firme) {
            Firme::firstOrCreate(['nom' => $firme['nom']], $firme);
        }
    }
}
