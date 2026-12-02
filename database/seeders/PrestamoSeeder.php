<?php

namespace Database\Seeders;

use App\Models\Prestamo;
use Illuminate\Database\Seeder;

class PrestamoSeeder extends Seeder
{
    public function run(): void
    {
        Prestamo::factory()->count(25)->create();
    }
}