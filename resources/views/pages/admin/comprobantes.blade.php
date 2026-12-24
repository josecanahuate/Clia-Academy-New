@extends('layouts.app')

@section('content')
    <x-app.filtros fechas :anios="$anios" :anio="$anio" :grados="$grados" />
    <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
        @foreach ($resumen as $titulo => $valor)<x-app.stat :titulo="$titulo" :valor="$valor" />@endforeach
    </div>
    <x-app.exportar ruta="admin.comprobantes.exportar" />

    <x-app.tabla :paginador="$comprobantes">
        <thead><tr><th>Estudiante</th><th>Grado</th><th>Año matriculado</th><th>Costo</th><th>Situación</th><th>Enviado</th><th>Comprobante</th></tr></thead>
        <tbody>
            @forelse ($comprobantes as $d)
                <tr>
                    <td class="font-medium">{{ $d->user->nombreCompleto() }}</td>
                    <td>{{ $d->user->grado?->nombre_grado ?? '—' }}</td>
                    <td>{{ $d->user->anio_matricula ?? '—' }}</td>
                    <td>B/. {{ $d->user->grado?->costo_matricula ?? '—' }}</td>
                    <td><x-app.paso :paso="$d->user->paso()" /></td>
                    <td>{{ $d->created_at?->format('d/m/Y') }}</td>
                    <td class="whitespace-nowrap">
                        <a href="{{ route('archivos.documento', $d) }}" target="_blank" class="btn btn-secundario btn-sm">Ver</a>
                        <a href="{{ route('archivos.documento', ['documento' => $d, 'descargar' => 1]) }}" class="btn btn-secundario btn-sm">Descargar</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-gray-500">No se registran pagos con estos filtros.</td></tr>
            @endforelse
        </tbody>
    </x-app.tabla>
@endsection
