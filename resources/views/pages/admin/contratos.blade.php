@extends('layouts.app')

@section('content')
    <p class="text-sm text-gray-500">Estudiantes con prueba disponible. Habilite el formulario cuando el acudiente haya firmado el contrato en el colegio.</p>
    <x-app.filtros :anios="$anios" :anio="$anio" :grados="$grados" />

    <x-app.tabla :paginador="$usuarios">
        <thead><tr><th>Estudiante</th><th>Grado</th><th>Año</th><th>Acudiente (contacto)</th><th>Prueba</th><th>Acciones</th></tr></thead>
        <tbody>
            @forelse ($usuarios as $u)
                <tr>
                    <td class="font-medium">{{ $u->nombreCompleto() }}</td>
                    <td>{{ $u->grado?->nombre_grado ?? '—' }}</td>
                    <td>{{ $u->anio_matricula ?? '—' }}</td>
                    <td>{{ $u->email }}<br><span class="text-xs text-gray-500">{{ $u->telefono }}</span></td>
                    <td>@if ($u->prueba)<a class="text-brand-600" href="{{ route('archivos.prueba', $u->prueba) }}" target="_blank">Ver PDF</a>@else — @endif</td>
                    <td>
                        <div class="flex gap-1.5">
                            <form method="POST" action="{{ route('admin.contratos.habilitar', $u) }}" data-confirmar="¿Confirma que se firmó el contrato y desea habilitar el formulario de {{ $u->nombreCompleto() }}?">
                                @csrf @method('PATCH')
                                <button class="btn btn-primario btn-sm">Habilitar formulario</button>
                            </form>
                            @can('toggle', $u)
                                <form method="POST" action="{{ route('admin.usuarios.estado', $u) }}" data-titulo="Desactivar usuario" data-boton="Desactivar" data-peligro data-confirmar="¿Desactivar a {{ $u->nombreCompleto() }}?">
                                    @csrf @method('PATCH')
                                    <button class="btn btn-secundario btn-sm">Desactivar</button>
                                </form>
                            @endcan
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-gray-500">No hay contratos pendientes.</td></tr>
            @endforelse
        </tbody>
    </x-app.tabla>
@endsection
