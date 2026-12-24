@extends('layouts.app')

@section('content')
    @php
        $gestiona = auth()->user()->can('admin.calendario.gestionar');
        $nuevo = fn (string $fecha) => ['url' => route('admin.eventos.store'), 'put' => false, 'titulo' => '', 'descripcion' => '', 'fecha' => $fecha, 'hora' => ''];
    @endphp

    <div class="flex flex-wrap items-center justify-between gap-3">
        <div class="flex items-center gap-2">
            <a href="{{ route('calendar', ['mes' => $mes->copy()->subMonth()->format('Y-m')]) }}" class="btn btn-secundario" aria-label="Mes anterior">&larr;</a>
            <h2 class="titulo-seccion w-40 text-center capitalize">{{ $mes->translatedFormat('F Y') }}</h2>
            <a href="{{ route('calendar', ['mes' => $mes->copy()->addMonth()->format('Y-m')]) }}" class="btn btn-secundario" aria-label="Mes siguiente">&rarr;</a>
            <a href="{{ route('calendar') }}" class="btn btn-secundario">Hoy</a>
        </div>
        @if ($gestiona)
            <button type="button" class="btn btn-primario" x-data @click="$dispatch('abrir-evento', @js($nuevo(now()->toDateString())))">Nuevo evento</button>
        @endif
    </div>

    <div class="overflow-x-auto rounded-xl border border-gray-200">
        <div class="grid min-w-[640px] grid-cols-7">
            @foreach (['Lun', 'Mar', 'Mié', 'Jue', 'Vie', 'Sáb', 'Dom'] as $d)
                <div class="border-b border-gray-200 px-2 py-2 text-xs font-semibold text-gray-500 uppercase">{{ $d }}</div>
            @endforeach
            @foreach ($dias as $dia)
                <div @class(['min-h-28 space-y-1 border-r border-b border-gray-100 p-1.5', 'bg-gray-50 text-gray-400' => ! $dia->isSameMonth($mes)])>
                    <span @class(['inline-flex h-6 w-6 items-center justify-center rounded-full text-xs', 'bg-brand-500 font-semibold text-white' => $dia->isToday()])>{{ $dia->day }}</span>
                    @foreach ($eventos[$dia->toDateString()] ?? [] as $e)
                        <button type="button" x-data class="block w-full cursor-pointer truncate rounded bg-brand-50 px-1.5 py-1 text-left text-xs text-brand-700"
                            @click="$dispatch('abrir-ver-evento', @js([
                                'url' => $gestiona ? route('admin.eventos.update', $e) : null, 'put' => true, 'titulo' => $e->titulo, 'descripcion' => $e->descripcion,
                                'fecha' => $e->fecha->toDateString(), 'hora' => $e->hora ? substr($e->hora, 0, 5) : '',
                            ]))">{{ $e->hora ? substr($e->hora, 0, 5).' ' : '' }}{{ $e->titulo }}</button>
                    @endforeach
                </div>
            @endforeach
        </div>
    </div>

    <x-app.modal nombre="ver-evento" titulo="Evento">
        <p class="font-medium" x-text="d.titulo"></p>
        <p class="text-sm text-gray-500" x-text="d.fecha + (d.hora ? ' · ' + d.hora : '')"></p>
        <p class="mt-2 text-sm whitespace-pre-line" x-text="d.descripcion"></p>
        @if ($gestiona)
            <div class="mt-4 flex gap-2">
                <button type="button" class="btn btn-secundario" @click="abierto = false; $dispatch('abrir-evento', d)">Editar</button>
                <form method="POST" :action="d.url" data-titulo="Eliminar" data-boton="Eliminar" data-peligro data-confirmar="¿Eliminar este evento?">
                    @csrf @method('DELETE')
                    <button class="btn btn-peligro">Eliminar</button>
                </form>
            </div>
        @endif
    </x-app.modal>

    @if ($gestiona)
        <x-app.modal nombre="evento" titulo="Evento">
            <form method="POST" :action="d.url" class="space-y-4">
                @csrf
                <template x-if="d.put"><input type="hidden" name="_method" value="PUT"></template>
                <div><label class="etiqueta">Título</label><input name="titulo" class="campo" maxlength="100" required :value="d.titulo"></div>
                <div class="grid grid-cols-2 gap-3">
                    <div><label class="etiqueta">Fecha</label><input type="date" name="fecha" class="campo" required :value="d.fecha"></div>
                    <div><label class="etiqueta">Hora (opcional)</label><input type="time" name="hora" class="campo" :value="d.hora"></div>
                </div>
                <div><label class="etiqueta">Descripción</label><textarea name="descripcion" rows="3" maxlength="500" class="campo" x-text="d.descripcion"></textarea></div>
                <button class="btn btn-primario w-full">Guardar</button>
            </form>
        </x-app.modal>
    @endif
@endsection
