<?php

namespace App\Http\Controllers\Admin;

use App\Enums\EstadoMatricula;
use App\Events\FormularioHabilitado;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ContratoController extends ListadoController
{
    public function index(Request $request)
    {
        $f = $this->filtros($request);

        return view('pages.admin.contratos', [
            'title' => 'Contratos Educativos',
            'usuarios' => $this->estudiantes($f)->with(['grado', 'prueba'])
                ->where('estado_id', EstadoMatricula::PruebaDisponible->value)
                ->latest()->latest('id')->paginate(10)->withQueryString(),
        ] + $this->opciones($f));
    }

    public function habilitar(User $usuario)
    {
        abort_unless($usuario->activo && $usuario->paso() === EstadoMatricula::PruebaDisponible, 422, 'El estudiante no está pendiente de contrato.');

        DB::transaction(function () use ($usuario) {
            $usuario->prueba?->update(['aprobado' => true]);
            $usuario->update(['estado_id' => EstadoMatricula::FormularioHabilitado->value]);
            FormularioHabilitado::dispatch($usuario);
        });

        return back()->with('success', 'Formulario habilitado para '.$usuario->nombreCompleto().'.');
    }
}
