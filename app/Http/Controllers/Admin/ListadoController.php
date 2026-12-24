<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Grado;
use App\Models\User;
use App\Support\CicloEscolar;
use Illuminate\Http\Request;

/** Base de los listados de estudiantes: mismos filtros (año, grado, nombre, fechas). */
abstract class ListadoController extends Controller
{
    protected function filtros(Request $request): array
    {
        return $request->validate([
            'anio' => ['nullable', 'string', 'max:5'], 'grado' => ['nullable', 'integer'], 'estado' => ['nullable', 'integer', 'between:1,5'],
            'buscar' => ['nullable', 'string', 'max:100'], 'desde' => ['nullable', 'date'], 'hasta' => ['nullable', 'date'],
        ]);
    }

    /** Solo estudiantes activos. */
    protected function estudiantes(array $filtros, int|string|null $anioPorDefecto = null)
    {
        return User::query()->estudiantes()->activos()->filtrar($filtros, $anioPorDefecto);
    }

    protected function opciones(array $filtros, int|string|null $anioPorDefecto = null): array
    {
        return [
            'grados' => Grado::orderBy('id')->get(),
            'anios' => User::aniosDisponibles(),
            'anio' => User::anioSeleccionado($filtros, $anioPorDefecto),
            'entrante' => CicloEscolar::entrante(),
        ];
    }
}
