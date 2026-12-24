@extends('layouts.app')

@section('content')
    <x-app.filtros :anios="$anios" :anio="$anio" :grados="$grados">
        <div>
            <label class="etiqueta" for="f_situacion">Situación</label>
            <select id="f_situacion" name="situacion" class="campo">
                @foreach (['pendiente' => 'Pendientes de prueba', 'subida' => 'Con prueba subida', 'todas' => 'Todos'] as $v => $t)
                    <option value="{{ $v }}" @selected($situacion === $v)>{{ $t }}</option>
                @endforeach
            </select>
        </div>
    </x-app.filtros>

    <x-app.tabla :paginador="$usuarios">
        <thead><tr><th>Estudiante</th><th>Grado</th><th>Año</th><th>Paso</th><th>Prueba</th><th>Acciones</th></tr></thead>
        <tbody>
            @forelse ($usuarios as $u)
                <tr>
                    <td class="font-medium">{{ $u->nombreCompleto() }}</td>
                    <td>{{ $u->grado?->nombre_grado ?? '—' }}</td>
                    <td>{{ $u->anio_matricula ?? '—' }}</td>
                    <td><x-app.paso :paso="$u->paso()" /></td>
                    <td>
                        @if ($u->prueba)
                            <a class="text-brand-600" href="{{ route('archivos.prueba', $u->prueba) }}" target="_blank">Ver PDF</a>
                        @else
                            —
                        @endif
                    </td>
                    <td>
                        <div class="flex gap-1.5">
                            <button type="button" class="btn btn-primario btn-sm" x-data
                                @click="$dispatch('abrir-prueba', @js(['url' => route('admin.pruebas.store', $u), 'nombre' => $u->nombreCompleto(), 'comentario' => $u->prueba?->comentario]))">{{ $u->prueba ? 'Editar' : 'Subir' }}</button>
                            @can('toggle', $u)
                                <form method="POST" action="{{ route('admin.usuarios.estado', $u) }}" data-titulo="Desactivar usuario" data-boton="Desactivar" data-peligro data-confirmar="¿Desactivar a {{ $u->nombreCompleto() }}? Dejará de aparecer en los listados.">
                                    @csrf @method('PATCH')
                                    <button class="btn btn-secundario btn-sm">Desactivar</button>
                                </form>
                            @endcan
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-gray-500">No hay estudiantes en esta lista.</td></tr>
            @endforelse
        </tbody>
    </x-app.tabla>

    <x-app.modal nombre="prueba" titulo="Prueba psicológica">
        <form method="POST" :action="d.url" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <p class="text-sm">Estudiante: <strong x-text="d.nombre"></strong></p>
            <div><label class="etiqueta">Archivo PDF (máx. 5 MB)</label><input type="file" name="prueba" accept="application/pdf" required class="campo"></div>
            <div><label class="etiqueta">Comentario</label><textarea name="comentario" rows="3" maxlength="2000" class="campo" x-text="d.comentario"></textarea></div>
            <button class="btn btn-primario w-full">Guardar y notificar</button>
        </form>
    </x-app.modal>
@endsection
