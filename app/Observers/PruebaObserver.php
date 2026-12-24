<?php

namespace App\Observers;

use App\Enums\EstadoMatricula;
use App\Events\PruebaSubida;
use App\Models\Prueba;
use Illuminate\Support\Facades\Storage;

class PruebaObserver
{
    public function created(Prueba $prueba): void
    {
        $usuario = $prueba->user;

        if ($usuario->paso() === EstadoMatricula::Registrado) {
            $usuario->update(['estado_id' => EstadoMatricula::PruebaDisponible->value]);
        }

        PruebaSubida::dispatch($usuario);
    }

    public function deleted(Prueba $prueba): void
    {
        Storage::disk('local')->delete($prueba->ruta_prueba);
    }
}
