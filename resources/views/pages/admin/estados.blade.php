@extends('layouts.app')

@section('content')
    <x-app.filtros fechas :anios="$anios" :anio="$anio" :grados="$grados">
        @if (request('estado'))<input type="hidden" name="estado" value="{{ request('estado') }}">@endif
    </x-app.filtros>

    <div class="grid grid-cols-2 gap-4 md:grid-cols-3 xl:grid-cols-6">
        <x-app.stat titulo="Todos" :valor="$conteos->sum()" :href="request()->fullUrlWithQuery(['estado' => null, 'page' => null])" />
        @foreach (\App\Enums\EstadoMatricula::cases() as $e)
            <x-app.stat :titulo="$e->pendiente()" :valor="$conteos[$e->value] ?? 0" :href="request()->fullUrlWithQuery(['estado' => $e->value, 'page' => null])" />
        @endforeach
    </div>

    <x-app.exportar ruta="admin.estados.exportar" />
    <x-app.tabla :paginador="$usuarios">
        <thead><tr><th>Estudiante</th><th>Grado</th><th>Año matriculado</th><th>Paso actual</th><th>Registrado</th></tr></thead>
        <tbody>
            @forelse ($usuarios as $u)
                <tr>
                    <td class="font-medium">{{ $u->nombreCompleto() }}</td>
                    <td>{{ $u->grado?->nombre_grado ?? '—' }}</td>
                    <td>{{ $u->anio_matricula ?? '—' }}</td>
                    <td><x-app.paso :paso="$u->paso()" /></td>
                    <td>{{ $u->created_at?->format('d/m/Y') }}</td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-gray-500">No hay estudiantes con estos filtros.</td></tr>
            @endforelse
        </tbody>
    </x-app.tabla>
@endsection
