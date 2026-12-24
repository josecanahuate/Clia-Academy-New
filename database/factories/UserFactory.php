<?php

namespace Database\Factories;

use App\Enums\EstadoMatricula;
use App\Models\User;
use App\Support\CicloEscolar;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Requiere los catálogos sembrados (CatalogosSeeder).
 *
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'estado_id' => EstadoMatricula::Registrado->value,
            'grado_id' => 1,
            'name' => fake()->firstName(),
            'apellido' => fake()->lastName(),
            'telefono' => '6000-0000',
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'activo' => true,
            'must_change_password' => false,
            'anio_matricula' => CicloEscolar::entrante(),
            'remember_token' => Str::random(10),
        ];
    }

    public function inactivo(): static
    {
        return $this->state(['activo' => false]);
    }

    public function paso(EstadoMatricula $paso): static
    {
        return $this->state(['estado_id' => $paso->value]);
    }

    public function estudiante(): static
    {
        return $this->afterCreating(fn (User $u) => $u->assignRole('Estudiante'));
    }

    public function admin(): static
    {
        return $this->state(['grado_id' => null, 'anio_matricula' => null])
            ->afterCreating(fn (User $u) => $u->assignRole('Administrador'));
    }
}
