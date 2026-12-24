<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

/** Datos base obligatorios en cualquier entorno. */
class CatalogosSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([EstadosTableSeeder::class, GradosSeeder::class, RoleSeeder::class, SeccionesSeeder::class]);
    }
}
