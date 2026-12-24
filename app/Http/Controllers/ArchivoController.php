<?php

namespace App\Http\Controllers;

use App\Models\DocumentoFormulario;
use App\Models\Prueba;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/** Archivos privados: solo el propietario o un administrador. */
class ArchivoController extends Controller
{
    public function prueba(Request $request, Prueba $prueba)
    {
        return $this->entregar($request, $prueba->user_id, $prueba->ruta_prueba, $prueba->nombre_archivo);
    }

    public function documento(Request $request, DocumentoFormulario $documento)
    {
        return $this->entregar($request, $documento->user_id, $documento->ruta_documento, $documento->nombre_archivo);
    }

    private function entregar(Request $request, int $propietario, string $ruta, string $nombre)
    {
        abort_unless($request->user()->id === $propietario || $request->user()->esAdministrador(), 403);
        $disco = Storage::disk('local');
        abort_unless($disco->exists($ruta), 404, 'El archivo no existe.');

        return $request->boolean('descargar') ? $disco->download($ruta, $nombre) : $disco->response($ruta, $nombre);
    }
}
