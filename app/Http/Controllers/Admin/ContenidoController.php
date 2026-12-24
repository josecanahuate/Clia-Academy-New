<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Grado;
use App\Models\SeccionInformativa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ContenidoController extends Controller
{
    public function edit()
    {
        return view('pages.admin.informacion', [
            'title' => 'Información del colegio',
            'secciones' => SeccionInformativa::orderBy('id')->get(),
            'grados' => Grado::orderBy('id')->get(),
        ]);
    }

    public function update(Request $request)
    {
        $datos = $request->validate([
            'secciones' => ['required', 'array'],
            'secciones.*.titulo' => ['required', 'string', 'max:150'],
            'secciones.*.contenido' => ['nullable', 'string', 'max:5000'],
            'costos' => ['required', 'array'],
            'costos.*' => ['required', 'numeric', 'min:0', 'max:99999'],
        ]);

        DB::transaction(function () use ($datos) {
            foreach (SeccionInformativa::whereKey(array_keys($datos['secciones']))->get() as $seccion) {
                $seccion->update($datos['secciones'][$seccion->id]);
            }
            foreach (Grado::whereKey(array_keys($datos['costos']))->get() as $grado) {
                $grado->update(['costo_matricula' => $datos['costos'][$grado->id]]);
            }
        });

        return back()->with('success', 'Información actualizada.');
    }
}
