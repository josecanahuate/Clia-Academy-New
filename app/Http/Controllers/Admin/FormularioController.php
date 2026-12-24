<?php

namespace App\Http\Controllers\Admin;

use App\Enums\EstadoMatricula;
use App\Models\FormularioMatricula;
use App\Models\User;
use App\Notifications\AvisoSistema;
use App\Services\Mensajeria;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FormularioController extends ListadoController
{
    public function index(Request $request)
    {
        $f = $this->filtros($request);
        $usuarios = $this->estudiantes($f)->where('estado_id', EstadoMatricula::FormularioEnviado->value);

        return view('pages.admin.formularios', [
            'title' => 'Formularios pendientes',
            'formularios' => FormularioMatricula::query()->with(['user.grado', 'documentos'])
                ->where('aprobado', false)->whereIn('user_id', $usuarios->select('users.id'))
                ->latest('updated_at')->paginate(10)->withQueryString(),
        ] + $this->opciones($f));
    }

    public function show(FormularioMatricula $formulario)
    {
        return view('pages.admin.formulario-ver', [
            'title' => 'Información de matrícula',
            'formulario' => $formulario->load(['user', 'documentos']),
        ]);
    }

    public function pdf(FormularioMatricula $formulario)
    {
        return Pdf::loadView('exports.formulario', ['formulario' => $formulario->load('user')])
            ->setPaper('letter')->download('matricula-'.str($formulario->nombre_estudiante)->slug().'.pdf');
    }

    public function aprobar(FormularioMatricula $formulario)
    {
        $this->pendiente($formulario);
        DB::transaction(function () use ($formulario) {
            $formulario->aprobado = true;
            $formulario->observacion = null;
            $formulario->save(); // El observer matricula al estudiante y le avisa.
        });

        return redirect()->route('admin.formularios.index')->with('success', 'Estudiante matriculado.');
    }

    public function devolver(Request $request, FormularioMatricula $formulario, Mensajeria $mensajeria)
    {
        $this->pendiente($formulario);
        $observacion = $request->validate(['observacion' => ['required', 'string', 'max:2000']])['observacion'];

        DB::transaction(function () use ($request, $formulario, $observacion, $mensajeria) {
            $formulario->observacion = $observacion;
            $formulario->save();

            /** @var User $usuario */
            $usuario = $formulario->user;
            $usuario->update(['estado_id' => EstadoMatricula::FormularioHabilitado->value]);
            $mensajeria->enviar($request->user(), [$usuario->id], 'Su formulario requiere correcciones',
                "Estimado/a {$usuario->nombreCompleto()}:\n\nPor favor corrija lo siguiente y vuelva a enviar el formulario:\n\n$observacion");
            $usuario->notify(new AvisoSistema('Formulario devuelto', 'Debe corregir y reenviar el formulario.', route('estudiante.formulario')));
        });

        return redirect()->route('admin.formularios.index')->with('success', 'Formulario devuelto al acudiente.');
    }

    private function pendiente(FormularioMatricula $formulario): void
    {
        abort_unless(! $formulario->aprobado && $formulario->user->paso() === EstadoMatricula::FormularioEnviado, 422, 'El formulario no está pendiente de aprobación.');
    }
}
