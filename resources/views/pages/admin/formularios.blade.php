@extends('layouts.app')

@section('content')
    <x-app.filtros fechas :anios="$anios" :anio="$anio" :grados="$grados" />

    <x-app.tabla :paginador="$formularios">
        <thead><tr><th>Estudiante</th><th>Grado</th><th>Año</th><th>Representante</th><th>Enviado</th><th>Archivos</th><th>Acciones</th></tr></thead>
        <tbody>
            @forelse ($formularios as $f)
                <tr>
                    <td class="font-medium">{{ $f->user->nombreCompleto() }}</td>
                    <td>{{ $f->grado_nuevo }}</td>
                    <td>{{ $f->anio_escolar }}</td>
                    <td>{{ $f->firma }}</td>
                    <td>{{ $f->updated_at->format('d/m/Y H:i') }}</td>
                    <td>
                        @foreach ($f->documentos as $d)
                            <a href="{{ route('archivos.documento', $d) }}" target="_blank" class="block text-brand-600">{{ $d->categoria_documento === 'comprobante_pago' ? 'Comprobante' : 'Diagnóstico' }}</a>
                        @endforeach
                    </td>
                    <td><a href="{{ route('admin.formularios.show', $f) }}" class="btn btn-primario btn-sm">Revisar</a></td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-gray-500">No hay formularios pendientes de aprobación.</td></tr>
            @endforelse
        </tbody>
    </x-app.tabla>
@endsection
