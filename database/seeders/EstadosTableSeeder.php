<?php

namespace Database\Seeders;

use App\Enums\EstadoMatricula;
use App\Models\Estado;
use Illuminate\Database\Seeder;

class EstadosTableSeeder extends Seeder
{
    public function run(): void
    {
        foreach (EstadoMatricula::cases() as $estado) {
            Estado::query()->upsert([['id' => $estado->value, 'nombre' => $estado->nombre()]], ['id'], ['nombre']);
        }
    }
}
