<?php

namespace App\Http\Controllers\Estudiante;

use App\Enums\EstadoMatricula;
use App\Http\Controllers\Controller;
use App\Http\Requests\FormularioMatriculaRequest;
use App\Models\DocumentoFormulario;
use App\Models\FormularioMatricula;
use App\Models\Grado;
use App\Models\SeccionInformativa;
use App\Support\CicloEscolar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class FormularioController extends Controller
{
    public function index(Request $request)
    {
        return view('pages.estudiante.formulario', [
            'title' => 'Formulario de Matrícula',
            'usuario' => $request->user(),
            'formulario' => $request->user()->formulario()->with('documentos')->first(),
            'aviso' => SeccionInformativa::where('clave', 'aviso_verano')->first(),
        ]);
    }

    public function create(Request $request)
    {
        if ($request->user()->paso() !== EstadoMatricula::FormularioHabilitado) {
            return redirect()->route('estudiante.formulario');
        }

        $previo = $request->user()->formulario;

        return view('pages.estudiante.formulario-crear', [
            'title' => 'Formulario de Matrícula',
            'previo' => $previo && ! $previo->aprobado ? $previo->load('documentos') : null,
            'anio' => $request->user()->anio_matricula ?? CicloEscolar::entrante(),
            'grados' => Grado::orderBy('id')->get(),
            'banco' => SeccionInformativa::where('clave', 'informacion_bancaria')->first(),
        ]);
    }

    public function store(FormularioMatriculaRequest $request)
    {
        $usuario = $request->user();
        $nuevos = [];
        $reemplazados = [];

        try {
            DB::transaction(function () use ($request, $usuario, &$nuevos, &$reemplazados) {
                $previo = $usuario->formulario;
                $formulario = $previo && ! $previo->aprobado ? $previo : new FormularioMatricula;

                $formulario->fill($request->safe()->except(['ruta_diagnostico', 'comprobante_pago']));
                $formulario->anio_escolar = $usuario->anio_matricula ?? CicloEscolar::entrante();
                $formulario->user_id = $usuario->id;
                $formulario->aprobado = false;
                $formulario->observacion = null;
                $formulario->setRelation('user', $usuario);

                // Los archivos se guardan antes de avisar; si algo falla, se revierte todo.
                $archivos = [];
                foreach (['ruta_diagnostico' => 'diagnostico', 'comprobante_pago' => 'comprobante_pago'] as $campo => $categoria) {
                    if ($archivo = $request->file($campo)) {
                        $nuevos[] = $ruta = $archivo->store('documentos', 'local');
                        $archivos[$categoria] = [
                            'nombre_archivo' => mb_substr($archivo->getClientOriginalName(), -200),
                            'tipo_documento' => $archivo->getMimeType(),
                            'ruta_documento' => $ruta,
                        ];
                    }
                }

                $formulario->save();

                foreach ($archivos as $categoria => $datos) {
                    $anteriores = $formulario->documentos()->where('categoria_documento', $categoria)->get();
                    foreach ($anteriores as $anterior) {
                        $reemplazados[] = $anterior->ruta_documento;
                        $anterior->delete();
                    }
                    DocumentoFormulario::create($datos + ['formulario_id' => $formulario->id, 'user_id' => $usuario->id, 'categoria_documento' => $categoria]);
                }
            });
        } catch (\Throwable $e) {
            Storage::disk('local')->delete($nuevos);
            throw $e;
        }

        Storage::disk('local')->delete($reemplazados);

        return redirect()->route('estudiante.formulario')->with('success', 'Formulario enviado con éxito. Administración lo revisará.');
    }
}
