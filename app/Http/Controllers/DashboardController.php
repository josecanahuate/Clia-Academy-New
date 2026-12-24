<?php

namespace App\Http\Controllers;

use App\Enums\EstadoMatricula;
use App\Models\Anuncio;
use App\Models\FormularioMatricula;
use App\Models\Grado;
use App\Models\SeccionInformativa;
use App\Models\User;
use App\Support\CicloEscolar;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $datos = [
            'title' => 'Panel',
            'anuncios' => Anuncio::query()->latest('id')->get(),
            'proceso' => SeccionInformativa::where('clave', 'proceso_matricula')->first(),
        ];

        if (! $request->user()->can('admin.area.dashboard')) {
            return view('pages.dashboard.estudiante', $datos);
        }

        $f = $request->validate([
            'anio' => ['nullable', 'string', 'max:5'], 'grado' => ['nullable', 'integer'],
            'desde' => ['nullable', 'date'], 'hasta' => ['nullable', 'date'],
        ]);
        $base = fn () => User::query()->estudiantes()->activos()->filtrar($f, CicloEscolar::entrante());

        $porEstado = $base()->selectRaw('estado_id, count(*) as total')->groupBy('estado_id')->pluck('total', 'estado_id');
        $porGrado = $base()->selectRaw('grado_id, count(*) as total, sum(estado_id = ?) as matriculados', [EstadoMatricula::Matriculado->value])
            ->groupBy('grado_id')->get()->keyBy('grado_id');
        $porMes = $base()->selectRaw("date_format(users.created_at, '%Y-%m') as mes, count(*) as total")->groupBy('mes')->orderBy('mes')->pluck('total', 'mes');
        $grados = Grado::query()->orderBy('id')->get();

        $formularios = fn (EstadoMatricula $estado) => FormularioMatricula::query()->with('user')
            ->whereIn('user_id', $base()->where('users.estado_id', $estado->value)->select('users.id'))
            ->latest()->limit(5)->get();

        return view('pages.dashboard.admin', $datos + [
            'filtros' => $f,
            'grados' => $grados,
            'anios' => User::aniosDisponibles(),
            'anio' => User::anioSeleccionado($f, CicloEscolar::entrante()),
            'total' => $porEstado->sum(),
            'porEstado' => $porEstado,
            'pendientes' => $formularios(EstadoMatricula::FormularioEnviado),
            'matriculados' => $formularios(EstadoMatricula::Matriculado),
            'graficas' => [
                'estados' => [
                    'etiquetas' => array_map(fn ($e) => $e->pendiente(), EstadoMatricula::cases()),
                    'valores' => array_map(fn ($e) => (int) ($porEstado[$e->value] ?? 0), EstadoMatricula::cases()),
                ],
                'grados' => [
                    'etiquetas' => $grados->map(fn ($g) => str($g->nombre_grado)->lower()->title()->toString())->all(),
                    'inscritos' => $grados->map(fn ($g) => (int) ($porGrado[$g->id]->total ?? 0))->all(),
                    'matriculados' => $grados->map(fn ($g) => (int) ($porGrado[$g->id]->matriculados ?? 0))->all(),
                ],
                'meses' => [
                    'etiquetas' => $porMes->keys()->map(fn ($m) => ucfirst(Carbon::parse($m.'-01')->translatedFormat('M Y')))->all(),
                    'valores' => $porMes->values()->map(fn ($v) => (int) $v)->all(),
                ],
            ],
        ]);
    }
}
