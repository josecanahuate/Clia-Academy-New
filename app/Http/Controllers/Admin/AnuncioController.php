<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Anuncio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AnuncioController extends Controller
{
    public function store(Request $request)
    {
        Anuncio::create($this->datos($request));

        return back()->with('success', 'Anuncio publicado.');
    }

    public function update(Request $request, Anuncio $anuncio)
    {
        $anterior = $anuncio->ruta_anuncios;
        $anuncio->update($this->datos($request));

        if ($anterior && $anterior !== $anuncio->ruta_anuncios) {
            Storage::disk('public')->delete($anterior);
        }

        return back()->with('success', 'Anuncio actualizado.');
    }

    public function destroy(Anuncio $anuncio)
    {
        if ($anuncio->ruta_anuncios) {
            Storage::disk('public')->delete($anuncio->ruta_anuncios);
        }
        $anuncio->delete();

        return back()->with('success', 'Anuncio eliminado.');
    }

    private function datos(Request $request): array
    {
        $datos = $request->validate([
            'titulo' => ['required', 'string', 'max:60'],
            'contenido' => ['nullable', 'string', 'max:150'],
            'imagen' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($imagen = $request->file('imagen')) {
            $datos += [
                'nombre_archivo' => mb_substr($imagen->getClientOriginalName(), -200),
                'tipo_archivo' => $imagen->getMimeType(),
                'ruta_anuncios' => $imagen->store('anuncios', 'public'),
            ];
        }
        unset($datos['imagen']);

        return $datos + ['user_id' => $request->user()->id];
    }
}
