@extends('layouts.app')

@section('content')
    <div class="flex justify-end gap-2 print:hidden">
        <a href="{{ route('documentos.pdf') }}" class="btn btn-secundario">Descargar PDF</a>
        <button type="button" class="btn btn-secundario" onclick="window.print()">Imprimir</button>
    </div>
    <div class="grid gap-5 lg:grid-cols-3">
        <div class="space-y-5 lg:col-span-2">
            @foreach (['documentos_requeridos', 'nota_documentos'] as $clave)
                @if ($s = $secciones->get($clave))
                    <section class="tarjeta">
                        <h2 class="titulo-seccion mb-3">{{ $s->titulo }}</h2>
                        <ol @class(['space-y-1.5 text-sm', 'list-inside list-decimal' => $clave === 'documentos_requeridos'])>
                            @foreach ($s->lineas() as $l)<li>{{ $l }}</li>@endforeach
                        </ol>
                    </section>
                @endif
            @endforeach
        </div>
        <div class="space-y-5">
            <section class="tarjeta">
                <h2 class="titulo-seccion mb-3">Costo de Matrícula</h2>
                @foreach ($grados as $g)
                    <p class="flex justify-between border-b border-gray-100 py-1.5 text-sm"><span>{{ $g->nombre_grado }}</span><strong>B/. {{ $g->costo_matricula }}</strong></p>
                @endforeach
            </section>
            @foreach (['informacion_bancaria', 'contacto'] as $clave)
                @if ($s = $secciones->get($clave))
                    <section class="tarjeta text-sm">
                        <h2 class="titulo-seccion mb-2">{{ $s->titulo }}</h2>
                        @foreach ($s->lineas() as $l)<p>{{ $l }}</p>@endforeach
                    </section>
                @endif
            @endforeach
        </div>
    </div>
@endsection
