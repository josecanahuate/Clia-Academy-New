@extends('layouts.app')

@section('content')
    <x-app.filtros :buscar="false" fechas :anios="$anios" :anio="$anio" :grados="$grados" />

    @php $consulta = request()->only('anio', 'grado', 'desde', 'hasta'); @endphp
    <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
        <x-app.stat titulo="Estudiantes activos" :valor="$total" :href="route('admin.estados.index', $consulta)" />
        <x-app.stat titulo="Pruebas pendientes" :valor="$porEstado[1] ?? 0" :href="route('admin.pruebas.index', $consulta)" />
        <x-app.stat titulo="Formularios por aprobar" :valor="$porEstado[4] ?? 0" :href="route('admin.formularios.index', $consulta)" />
        <x-app.stat titulo="Matriculados" :valor="$porEstado[5] ?? 0" :href="route('admin.matriculados.index', ['anio' => $anio] + $consulta)" />
    </div>

    <div class="grid gap-5 lg:grid-cols-3">
        <section class="tarjeta"><h2 class="titulo-seccion mb-2">Estudiantes por paso</h2><div id="grafica-estados"></div></section>
        <section class="tarjeta lg:col-span-2"><h2 class="titulo-seccion mb-2">Estudiantes y matriculados por grado</h2><div id="grafica-grados"></div></section>
        <section class="tarjeta lg:col-span-3"><h2 class="titulo-seccion mb-2">Registros por mes</h2><div id="grafica-meses"></div></section>
    </div>
    <script type="application/json" id="graficas-datos">@json($graficas)</script>

    <div class="grid gap-5 lg:grid-cols-2">
        @foreach ([['Últimos formularios (pendientes de aprobación)', $pendientes], ['Últimas matrículas', $matriculados]] as [$titulo, $lista])
            <section class="tarjeta overflow-x-auto">
                <h2 class="titulo-seccion mb-3">{{ $titulo }}</h2>
                <table class="tabla">
                    <thead><tr><th>Estudiante</th><th>Grado</th><th>Fecha</th><th></th></tr></thead>
                    <tbody>
                        @forelse ($lista as $f)
                            <tr>
                                <td>{{ $f->user->nombreCompleto() }}</td>
                                <td>{{ $f->grado_nuevo }}</td>
                                <td>{{ $f->updated_at->format('d/m/Y') }}</td>
                                <td><a href="{{ route('admin.formularios.show', $f) }}" class="btn btn-secundario btn-sm">Ver</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-gray-500">Sin registros.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </section>
        @endforeach
    </div>

    @include('pages.dashboard._comunes')
@endsection
