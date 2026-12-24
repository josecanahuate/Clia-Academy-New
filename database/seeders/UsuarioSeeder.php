<?php

namespace Database\Seeders;

use App\Enums\EstadoMatricula;
use App\Models\Grado;
use App\Models\User;
use App\Support\CicloEscolar;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;


class UsuarioSeeder extends Seeder
{
    public function run(): void
    {
        // En una base vacía faltan los roles, permisos, estados y grados.
        if (! Role::where('name', 'Administrador')->exists()) {
            $this->call(CatalogosSeeder::class);
        }

        $produccion = app()->environment('production');
        $claveAdmin = config('app.admin.password') ?: ($produccion ? null : 'Clia.Admin2026');

        if ($claveAdmin) {
            $this->crear('Administrador', config('app.admin.email'), $claveAdmin, ['name' => 'Administrador', 'apellido' => 'CLIA']);
        } else {
            $this->command?->error('Defina ADMIN_PASSWORD en el .env para crear el administrador en producción.');
        }

        if (! $produccion) {
            $this->crear('Estudiante', 'estudiante@clia.academy', 'Clia.Estudiante2026', [
                'name' => 'Estudiante', 'apellido' => 'Prueba',
                'grado_id' => Grado::orderBy('id')->value('id'),
                'anio_matricula' => CicloEscolar::entrante(),
            ]);
        }
    }

    private function crear(string $rol, string $correo, string $clave, array $datos): void
    {
        if (User::where('email', $correo)->exists()) {
            $this->command?->warn("Ya existe un usuario con el correo $correo; no se modificó.");

            return;
        }

        User::create($datos + [
            'telefono' => '0000-0000', 'email' => $correo, 'password' => $clave,
            'estado_id' => EstadoMatricula::Registrado->value, 'must_change_password' => false,
        ])->assignRole($rol);

        $this->command?->info("$rol creado: $correo");
    }
}
