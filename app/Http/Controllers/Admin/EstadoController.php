<?php

namespace App\Http\Controllers\Admin;

use App\Support\Exportar;
use Illuminate\Http\Request;

class EstadoController extends ListadoController
{
    public function index(Request $request)
    {
        $f = $this->filtros($request);
        // Las tarjetas respetan todos los filtros menos el de paso, que es el que ellas mismas representan.
        $conteos = $this->estudiantes(['estado' => null] + $f)->selectRaw('estado_id, count(*) as total')->groupBy('estado_id')->pluck('total', 'estado_id');

        return view('pages.admin.estados', [
            'title' => 'Estados de los usuarios',
            'conteos' => $conteos,
            'usuarios' => $this->estudiantes($f)->with('grado')
                ->orderByDesc('anio_matricula')->latest()->latest('id')->paginate(10)->withQueryString(),
        ] + $this->opciones($f));
    }

    public function exportar(Request $request, string $formato)
    {
        return Exportar::listado($formato, 'Estados de los estudiantes',
            ['Estudiante', 'Grado', 'Año matriculado', 'Paso actual', 'Registrado'],
            $this->estudiantes($this->filtros($request))->with('grado')->orderByDesc('anio_matricula')->get()->map(fn ($u) => [
                $u->nombreCompleto(), $u->grado?->nombre_grado, $u->anio_matricula, $u->paso()->pendiente(), $u->created_at?->format('d/m/Y'),
            ]));
    }
}
