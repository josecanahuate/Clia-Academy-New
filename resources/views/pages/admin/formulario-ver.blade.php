@extends('layouts.app')

@section('content')
    @php $porAprobar = ! $formulario->aprobado && $formulario->user->estado_id === 4; @endphp
    <section class="tarjeta flex flex-wrap items-center justify-between gap-3">
        <div>
            <p class="font-semibold">{{ $formulario->user->nombreCompleto() }}</p>
            <p class="text-sm text-gray-500">{{ $formulario->user->email }} · {{ $formulario->user->telefono }}</p>
            <x-app.paso :paso="$formulario->user->paso()" />
        </div>
        <div class="flex flex-wrap gap-2">
            @foreach ($formulario->documentos as $d)
                <a href="{{ route('archivos.documento', $d) }}" target="_blank" class="btn btn-secundario">{{ $d->categoria_documento === 'comprobante_pago' ? 'Ver comprobante' : 'Ver diagnóstico' }}</a>
            @endforeach
            <a href="{{ route('admin.formularios.pdf', $formulario) }}" class="btn btn-secundario">Descargar PDF</a>
            <button type="button" class="btn btn-secundario" onclick="window.print()">Imprimir</button>
            @if ($porAprobar)
                <button type="button" class="btn btn-peligro" x-data @click="$dispatch('abrir-devolver')">Devolver</button>
                <form method="POST" action="{{ route('admin.formularios.aprobar', $formulario) }}" data-confirmar="¿Aprobar y matricular al estudiante?">
                    @csrf @method('PATCH')
                    <button class="btn btn-primario">Aprobar matrícula</button>
                </form>
            @endif
        </div>
    </section>

    @if ($formulario->observacion)
        <p class="tarjeta text-sm"><strong>Observación enviada al acudiente:</strong> {{ $formulario->observacion }}</p>
    @endif

    <div class="grid gap-5 lg:grid-cols-2">@include('exports._ficha')</div>

    @if ($porAprobar)
        <x-app.modal nombre="devolver" titulo="Devolver para corrección">
            <form method="POST" action="{{ route('admin.formularios.devolver', $formulario) }}" class="space-y-4">
                @csrf @method('PATCH')
                <div><label class="etiqueta">¿Qué falta o debe corregirse?</label><textarea name="observacion" rows="4" maxlength="2000" required class="campo"></textarea></div>
                <button class="btn btn-primario w-full">Enviar al acudiente</button>
            </form>
        </x-app.modal>
    @endif
@endsection
