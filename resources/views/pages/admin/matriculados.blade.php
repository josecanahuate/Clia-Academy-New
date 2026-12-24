@extends('layouts.app')

@section('content')
    <x-app.filtros :anios="$anios" :anio="$anio" :grados="$grados" />
    <x-app.exportar ruta="admin.matriculados.exportar" />

    <x-app.tabla :paginador="$usuarios">
        <thead><tr><th>Estudiante</th><th>Grado</th><th>Año</th><th>Cédula</th><th>Representante</th><th>Contacto</th><th>Acciones</th></tr></thead>
        <tbody>
            @forelse ($usuarios as $u)
                <tr>
                    <td class="font-medium">{{ $u->nombreCompleto() }}</td>
                    <td>{{ $u->grado?->nombre_grado ?? '—' }}</td>
                    <td>{{ $u->anio_matricula }}</td>
                    <td>{{ $u->formulario?->cedula_estudiante ?? '—' }}</td>
                    <td>{{ $u->formulario?->firma ?? '—' }}</td>
                    <td>{{ $u->email }}</td>
                    <td>
                        @if ($u->formulario)
                            <a href="{{ route('admin.formularios.show', $u->formulario) }}" class="btn btn-secundario btn-sm">Ver</a>
                        @else
                            <span class="text-xs text-gray-500">Sin formulario</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-gray-500">No hay estudiantes matriculados con estos filtros.</td></tr>
            @endforelse
        </tbody>
    </x-app.tabla>
@endsection
