<?php

namespace App\Observers;

use App\Enums\EstadoMatricula;
use App\Events\EstudianteMatriculado;
use App\Events\FormularioEnviado;
use App\Models\FormularioMatricula;
use App\Models\Grado;

class FormularioObserver
{
    public function saved(FormularioMatricula $formulario): void
    {
        $usuario = $formulario->user;

        // Envío inicial o reenvío tras una corrección.
        if (! $formulario->aprobado && $usuario->paso() === EstadoMatricula::FormularioHabilitado && $formulario->observacion === null) {
            $usuario->update(['estado_id' => EstadoMatricula::FormularioEnviado->value]);
            FormularioEnviado::dispatch($usuario);

            return;
        }

        if ($formulario->aprobado && $formulario->wasChanged('aprobado')) {
            $usuario->update([
                'estado_id' => EstadoMatricula::Matriculado->value,
                'anio_matricula' => $formulario->anio_escolar ?? $usuario->anio_matricula,
                'grado_id' => Grado::where('nombre_grado', $formulario->grado_nuevo)->value('id') ?? $usuario->grado_id,
            ]);
            EstudianteMatriculado::dispatch($usuario);
        }
    }
}
