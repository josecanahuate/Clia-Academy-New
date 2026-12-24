@extends('layouts.app')

@section('content')
    <p class="text-sm text-gray-500">Cada línea del contenido se muestra como un elemento de la lista. Los cambios se ven de inmediato.</p>
    <form method="POST" action="{{ route('admin.informacion.update') }}" class="space-y-5" data-en-linea>
        @csrf @method('PUT')
        <section class="tarjeta">
            <h2 class="titulo-seccion mb-3">Costo de matrícula (B/.)</h2>
            <div class="grid grid-cols-2 gap-3 md:grid-cols-4">
                @foreach ($grados as $g)
                    <div>
                        <label class="etiqueta" for="costo_{{ $g->id }}">{{ $g->nombre_grado }}</label>
                        <input id="costo_{{ $g->id }}" type="number" step="0.01" min="0" name="costos[{{ $g->id }}]" value="{{ old("costos.$g->id", $g->costo_matricula) }}" required class="campo">
                    </div>
                @endforeach
            </div>
        </section>
        <div class="grid gap-5 lg:grid-cols-2">
            @foreach ($secciones as $s)
                <section class="tarjeta space-y-3">
                    <div><label class="etiqueta">Título</label><input name="secciones[{{ $s->id }}][titulo]" value="{{ old("secciones.$s->id.titulo", $s->titulo) }}" maxlength="150" required class="campo"></div>
                    <div><label class="etiqueta">Contenido</label><textarea name="secciones[{{ $s->id }}][contenido]" rows="8" maxlength="5000" class="campo">{{ old("secciones.$s->id.contenido", $s->contenido) }}</textarea></div>
                </section>
            @endforeach
        </div>
        <button class="btn btn-primario">Guardar cambios</button>
    </form>
@endsection
