<?php

namespace Database\Seeders;

use App\Enums\EstadoMatricula;
use App\Models\User;
use App\Support\CicloEscolar;
use Illuminate\Database\Seeder;

/** Cuentas de PRUEBA. Nunca se crean en producción. */
class UsersTableSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('production')) {
            return;
        }

        $cuentas = [
            ['Administración', 'Clia', 'admin@clia.test', 'Administrador', EstadoMatricula::Registrado, null],
            ['Ana', 'Gómez', 'ana@clia.test', 'Estudiante', EstadoMatricula::Registrado, 1],
            ['Luis', 'Torres', 'luis@clia.test', 'Estudiante', EstadoMatricula::FormularioHabilitado, 3],
        ];

        foreach ($cuentas as [$nombre, $apellido, $correo, $rol, $estado, $grado]) {
            User::query()->firstOrCreate(['email' => $correo], [
                'name' => $nombre, 'apellido' => $apellido, 'telefono' => '6000-0000',
                'password' => 'Clia.Pruebas2026', 'estado_id' => $estado->value, 'grado_id' => $grado,
                'anio_matricula' => $rol === 'Estudiante' ? CicloEscolar::entrante() : null,
            ])->syncRoles([$rol]);
        }
    }
}
