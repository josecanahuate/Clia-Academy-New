<?php

namespace App\Support;

use Illuminate\Support\Str;

class Clave
{
    /**
     * Contraseña temporal: primerNombre + primerApellido + lubich$ + año actual.
     * Es predecible, por eso siempre se obliga a cambiarla en el primer ingreso.
     */
    public static function temporal(string $nombre, string $apellido): string
    {
        $primera = fn (string $texto) => Str::lower(Str::ascii(Str::before(trim($texto).' ', ' ')));

        return $primera($nombre).$primera($apellido).'lubich$'.now()->year;
    }
}
