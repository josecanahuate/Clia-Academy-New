@extends('layouts.app')

@section('content')
    @php $paso = $usuario->paso(); @endphp

    @if ($paso === \App\Enums\EstadoMatricula::FormularioHabilitado)
        <section class="tarjeta space-y-3 border-l-4 border-l-acento-500 text-sm">
            <p>Estimado usuario, antes de finalizar el formulario, en el último paso se le solicitará adjuntar el comprobante de pago de matrícula. Sin este comprobante, no podrá completar el envío del formulario. Agradecemos su comprensión.</p>
            @if ($formulario?->observacion)
                <p class="rounded-lg bg-acento-50 p-3"><strong>Correcciones solicitadas:</strong> {{ $formulario->observacion }}</p>
            @endif
            <a href="{{ route('estudiante.formulario.create') }}" class="btn btn-primario">{{ $formulario?->observacion ? 'Corregir formulario' : 'Completar formulario' }}</a>
        </section>
    @elseif ($paso->value < 3)
        <section class="tarjeta text-sm">
            El formulario aún no está habilitado. Para acceder, es necesario acudir a las instalaciones del Colegio y proceder con la firma del contrato de Servicios Educativos.
        </section>
    @elseif ($paso === \App\Enums\EstadoMatricula::FormularioEnviado)
        <section class="tarjeta text-sm">Su formulario fue enviado y está en revisión. Le avisaremos cuando sea aprobado.</section>
    @else
        <section class="tarjeta text-sm"><span class="insignia insignia-verde">Matriculado</span> La matrícula fue aprobada.</section>
    @endif

    @if ($formulario && $paso->value >= 4)
        <section class="tarjeta grid gap-3 text-sm sm:grid-cols-2">
            @foreach ([
                'Estudiante' => $formulario->nombre_estudiante, 'Año escolar' => $formulario->anio_escolar, 'Cédula' => $formulario->cedula_estudiante,
                'Edad' => $formulario->edad_estudiante, 'Grado que cursará' => $formulario->grado_nuevo, 'Nombre de la madre' => $formulario->nombre_madre,
                'Celular de la madre' => $formulario->celular_madre, 'Nombre del padre' => $formulario->nombre_padre, 'Celular del padre' => $formulario->celular_padre,
            ] as $etiqueta => $valor)
                <p><span class="text-gray-500">{{ $etiqueta }}:</span> {{ $valor ?: '—' }}</p>
            @endforeach
        </section>
    @endif

    @if ($aviso && $paso->value >= 3)
        <p class="text-sm"><a href="{{ route('verano.index') }}" class="text-brand-600 underline">Recuerde revisar la información del {{ $aviso->titulo }}.</a></p>
    @endif
@endsection
