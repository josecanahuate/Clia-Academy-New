<?php

namespace Database\Seeders;

use App\Models\Grado;
use Illuminate\Database\Seeder;

class GradosSeeder extends Seeder
{
    public const GRADOS = ['PRE-KINDER', 'KINDER', 'PRIMER GRADO', 'SEGUNDO GRADO', 'TERCER GRADO', 'CUARTO GRADO', 'QUINTO GRADO', 'SEXTO GRADO'];

    public function run(): void
    {
        foreach (self::GRADOS as $i => $nombre) {
            Grado::query()->firstOrCreate(['id' => $i + 1], ['nombre_grado' => $nombre, 'costo_matricula' => $i < 2 ? 350 : 390]);
        }
    }
}
