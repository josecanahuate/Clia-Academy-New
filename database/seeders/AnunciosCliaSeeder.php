<?php

namespace Database\Seeders;

use App\Models\Anuncio;
use Illuminate\Database\Seeder;

class AnunciosCliaSeeder extends Seeder
{
    public function run(): void
    {
        Anuncio::query()->firstOrCreate(['titulo' => 'Bienvenidos'], ['contenido' => 'Matrícula abierta para nuevos ingresos.']);
    }
}
