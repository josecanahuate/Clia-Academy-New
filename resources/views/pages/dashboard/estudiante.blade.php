@extends('layouts.app')

@section('content')
    @php $paso = auth()->user()->paso(); @endphp
    <section class="tarjeta">
        <p class="mb-3 text-sm text-gray-500">Hola, <strong class="text-gray-800">{{ auth()->user()->nombreCompleto() }}</strong>. Este es el avance de su matrícula:</p>
        <ol class="flex flex-wrap gap-2">
            @foreach (\App\Enums\EstadoMatricula::cases() as $e)
                <li @class(['insignia', 'insignia-verde' => $e->value < $paso->value || $paso->value === 5, 'insignia-celeste ring-1 ring-brand-500' => $e === $paso && $paso->value < 5, 'insignia-gray' => $e->value > $paso->value])>
                    {{ $e->value }}. {{ $e->nombre() }}
                </li>
            @endforeach
        </ol>
    </section>
    @include('pages.dashboard._comunes')
@endsection
