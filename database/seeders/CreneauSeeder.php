<?php

namespace Database\Seeders;

use App\Models\Creneau;
use Illuminate\Database\Seeder;

class CreneauSeeder extends Seeder
{
    public function run(): void
    {
        Creneau::create(['jour' => '2026-12-14', 'debut' => '09:00', 'fin' => '10:00']);
        Creneau::create(['jour' => '2026-12-14', 'debut' => '10:00', 'fin' => '11:00']);
        Creneau::create(['jour' => '2026-12-15', 'debut' => '14:00', 'fin' => '15:00']);
    }
}