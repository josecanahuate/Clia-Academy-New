<?php

namespace App\Http\Controllers\Admin;

use App\Enums\EstadoMatricula;
use App\Models\User;
use App\Support\CicloEscolar;
use App\Support\Exportar;
use Illuminate\Http\Request;

class MatriculadoController extends ListadoController
{
    public function index(Request $request)
    {
        $f = $this->filtros($request);

        return view('pages.admin.matriculados', [
            'title' => 'Matriculados',
            'usuarios' => $this->consulta($f)->paginate(10)->withQueryString(),
        ] + $this->opciones($f, $this->porDefecto()));
    }

    public function exportar(Request $request, string $formato)
    {
        $f = $this->filtros($request);

        return Exportar::listado($formato, 'Estudiantes matriculados',
            ['Estudiante', 'Grado', 'Año', 'Cédula', 'Acudiente', 'Celular madre', 'Celular padre', 'Correo'],
            $this->consulta($f)->get()->map(fn (User $u) => [
                $u->nombreCompleto(), $u->grado?->nombre_grado, $u->anio_matricula, $u->formulario?->cedula_estudiante,
                $u->formulario?->firma, $u->formulario?->celular_madre, $u->formulario?->celular_padre, $u->email,
            ]));
    }

    private function porDefecto(): int
    {
        return CicloEscolar::entrante();
    }

    private function consulta(array $f)
    {
        return $this->estudiantes($f, $this->porDefecto())->with(['grado', 'formulario'])
            ->where('estado_id', EstadoMatricula::Matriculado->value)
            ->orderBy('name')->orderBy('apellido');
    }
}
