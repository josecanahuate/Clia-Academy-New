<?php

namespace App\Http\Controllers\Admin;

use App\Enums\EstadoMatricula;
use App\Models\Prueba;
use App\Models\User;
use Illuminate\Http\Request;

class PruebaController extends ListadoController
{
    public function index(Request $request)
    {
        $f = $this->filtros($request);
        $situacion = $request->validate(['situacion' => ['nullable', 'in:pendiente,subida,todas']])['situacion'] ?? 'pendiente';

        return view('pages.admin.pruebas', [
            'title' => 'Pruebas Psicológicas',
            'situacion' => $situacion,
            'usuarios' => $this->estudiantes($f)->with(['grado', 'prueba'])
                ->when($situacion === 'pendiente', fn ($q) => $q->where('estado_id', EstadoMatricula::Registrado->value))
                ->when($situacion === 'subida', fn ($q) => $q->whereHas('pruebas'))
                ->latest()->latest('id')->paginate(10)->withQueryString(),
        ] + $this->opciones($f));
    }

    public function store(Request $request, User $usuario)
    {
        abort_unless($usuario->hasRole('Estudiante') && $usuario->activo, 404);
        $datos = $request->validate([
            'prueba' => ['required', 'file', 'mimes:pdf', 'max:5120'],
            'comentario' => ['nullable', 'string', 'max:2000'],
        ]);

        $archivo = $request->file('prueba');
        $anteriores = $usuario->pruebas()->get();

        Prueba::create([
            'user_id' => $usuario->id,
            'nombre_archivo' => mb_substr($archivo->getClientOriginalName(), -200),
            'tipo_documento' => $archivo->getMimeType(),
            'ruta_prueba' => $archivo->store('pruebas', 'local'),
            'comentario' => $datos['comentario'] ?? null,
            'aprobado' => (bool) $anteriores->firstWhere('aprobado', true),
        ]);
        $anteriores->each->delete(); // Se conserva solo la versión vigente.

        return back()->with('success', 'Prueba subida y estudiante notificado.');
    }
}
