<?php

namespace App\Support;

class CicloEscolar
{
    /** Año escolar para el que se está matriculando. */
    public static function entrante(): int
    {
        return (int) now()->year + 1;
    }
}
