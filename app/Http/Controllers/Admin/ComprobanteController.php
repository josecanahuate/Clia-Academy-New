<?php

namespace App\Http\Controllers\Admin;

use App\Enums\EstadoMatricula;
use App\Models\DocumentoFormulario;
use App\Support\CicloEscolar;
use App\Support\Exportar;
use Illuminate\Http\Request;

class ComprobanteController extends ListadoController
{
    public function index(Request $request)
    {
        $f = $this->filtros($request);
        $todos = $this->consulta($f)->get();

        return view('pages.admin.comprobantes', [
            'title' => 'Comprobantes de pago',
            'comprobantes' => $this->consulta($f)->paginate(10)->withQueryString(),
            'resumen' => [
                'Comprobantes' => $todos->count(),
                'De matriculados' => $todos->where('user.estado_id', EstadoMatricula::Matriculado->value)->count(),
                'Por aprobar' => $todos->where('user.estado_id', EstadoMatricula::FormularioEnviado->value)->count(),
                'Monto de referencia' => 'B/. '.number_format($todos->sum(fn ($d) => (float) $d->user->grado?->costo_matricula), 2),
            ],
        ] + $this->opciones($f, $this->entrante()));
    }

    public function exportar(Request $request, string $formato)
    {
        return Exportar::listado($formato, 'Comprobantes de pago',
            ['Estudiante', 'Grado', 'Año matriculado', 'Costo (B/.)', 'Situación', 'Fecha de envío'],
            $this->consulta($this->filtros($request))->get()->map(fn ($d) => [
                $d->user->nombreCompleto(), $d->user->grado?->nombre_grado, $d->user->anio_matricula,
                $d->user->grado?->costo_matricula, $d->user->paso()->pendiente(), $d->created_at?->format('d/m/Y'),
            ]));
    }

    private function entrante(): int
    {
        return CicloEscolar::entrante();
    }

    /** Aquí las fechas filtran el envío del comprobante, no el registro del usuario. */
    private function consulta(array $f)
    {
        $usuarios = $this->estudiantes(array_diff_key($f, ['desde' => 0, 'hasta' => 0]), $this->entrante());

        return DocumentoFormulario::query()->with('user.grado')
            ->where('categoria_documento', 'comprobante_pago')
            ->whereIn('user_id', $usuarios->select('users.id'))
            ->when($f['desde'] ?? null, fn ($q, $v) => $q->whereDate('created_at', '>=', $v))
            ->when($f['hasta'] ?? null, fn ($q, $v) => $q->whereDate('created_at', '<=', $v))
            ->latest()->latest('id');
    }
}
