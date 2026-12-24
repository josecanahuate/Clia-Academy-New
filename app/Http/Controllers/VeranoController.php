<?php

namespace App\Http\Controllers;

use App\Models\CursoVerano;
use App\Models\SeccionInformativa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VeranoController extends Controller
{
    public function index(Request $request)
    {
        $buscar = (string) ($request->validate(['buscar' => ['nullable', 'string', 'max:100']])['buscar'] ?? '');
        // El filtro es solo del administrador.
        $buscar = $request->user()->can('admin.verano.gestionar') ? $buscar : '';

        return view('pages.verano', [
            'title' => 'Curso de Verano',
            'buscar' => $buscar,
            'cursos' => CursoVerano::query()
                ->when($buscar !== '', fn ($q) => $q->where('nombre_grado', 'like', '%'.addcslashes($buscar, '%_\\').'%'))
                ->orderBy('id')->paginate(9)->withQueryString(),
            'aviso' => SeccionInformativa::where('clave', 'aviso_verano')->first(),
        ]);
    }

    public function store(Request $request)
    {
        CursoVerano::create($this->datos($request, true));

        return back()->with('success', 'Informativo publicado.');
    }

    public function update(Request $request, CursoVerano $curso)
    {
        $anterior = $curso->ruta_curso;
        $curso->update($this->datos($request, false));

        if ($anterior !== $curso->ruta_curso) {
            Storage::disk('public')->delete($anterior);
        }

        return back()->with('success', 'Informativo actualizado.');
    }

    public function destroy(CursoVerano $curso)
    {
        Storage::disk('public')->delete($curso->ruta_curso);
        $curso->delete();

        return back()->with('success', 'Informativo eliminado.');
    }

    private function datos(Request $request, bool $nuevo): array
    {
        $datos = $request->validate([
            'nombre_grado' => ['required', 'string', 'max:100'],
            'archivo' => [$nuevo ? 'required' : 'nullable', 'file', 'mimes:pdf,png,jpg,jpeg', 'max:5120'],
        ]);

        if ($archivo = $request->file('archivo')) {
            $datos += [
                'nombre_archivo' => mb_substr($archivo->getClientOriginalName(), -200),
                'tipo_archivo' => $archivo->getMimeType(),
                'ruta_curso' => $archivo->store('verano', 'public'),
                'user_id' => $request->user()->id,
            ];
        }
        unset($datos['archivo']);

        return $datos;
    }
}
