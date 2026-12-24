@extends('layouts.app')

@section('content')
    <section class="tarjeta text-sm">
        <h2 class="titulo-seccion mb-2">Prueba Psicológica · Información de Matrícula</h2>
        <p>Estimado usuario, una vez disponible la prueba psicológica, deberá acudir al colegio para firmar el contrato de Servicios Educativos y entregar los documentos físicos del estudiante. Gracias por su comprensión.</p>
    </section>

    <section class="tarjeta space-y-2 text-sm">
        <p><span class="text-gray-500">Nombre del estudiante:</span> <strong>{{ $usuario->nombreCompleto() }}</strong></p>
        <p><span class="text-gray-500">Grado:</span> {{ $usuario->grado?->nombre_grado ?? '—' }}</p>
        <p class="whitespace-pre-line"><span class="text-gray-500">Comentario:</span> {{ $prueba?->comentario ?: 'Sin comentarios.' }}</p>
    </section>

    @if ($prueba)
        <div class="flex gap-2">
            <a href="{{ route('archivos.prueba', ['prueba' => $prueba, 'descargar' => 1]) }}" class="btn btn-primario">Descargar PDF</a>
            <a href="{{ route('archivos.prueba', $prueba) }}" target="_blank" class="btn btn-secundario">Abrir en otra pestaña</a>
        </div>
        <iframe src="{{ route('archivos.prueba', $prueba) }}" title="Prueba psicológica" class="h-[70vh] w-full rounded-xl border border-gray-200"></iframe>
    @else
        <p class="tarjeta text-center text-sm text-gray-500">La prueba psicológica aún no está disponible.</p>
    @endif
@endsection
