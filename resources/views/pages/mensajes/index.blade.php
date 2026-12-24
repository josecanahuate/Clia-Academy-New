@extends('layouts.app')

@section('content')
    @include('pages.mensajes._pestanas')
    <x-app.filtros :buscar="false">
        <div class="min-w-48 flex-1">
            <label class="etiqueta" for="m_buscar">Asunto o participante</label>
            <input id="m_buscar" type="search" name="buscar" value="{{ request('buscar') }}" maxlength="100" class="campo">
        </div>
        <label class="flex items-center gap-2 py-2 text-sm"><input type="checkbox" name="sin_leer" value="1" @checked(request('sin_leer'))> Solo sin leer</label>
    </x-app.filtros>

    <div class="tarjeta divide-y divide-gray-100">
        @forelse ($hilos as $hilo)
            @php
                $yo = auth()->id();
                $mio = $hilo->participants->firstWhere('user_id', $yo);
                $nuevo = ! $mio?->last_read || $mio->last_read->lt($hilo->updated_at);
                $otros = $hilo->participants->where('user_id', '!=', $yo)->map(fn ($p) => $p->user?->nombreCompleto())->filter()->implode(', ');
            @endphp
            <a href="{{ route('mensajes.show', $hilo->id) }}" class="flex flex-wrap items-center gap-x-4 gap-y-1 py-3 hover:bg-gray-50">
                <span @class(['w-52 truncate text-sm', 'font-semibold' => $nuevo])>{{ $otros ?: 'Usted' }}</span>
                <span class="min-w-0 flex-1 truncate text-sm">
                    <span @class(['font-semibold' => $nuevo])>{{ $hilo->subject }}</span>
                    <span class="text-gray-500">— {{ \Illuminate\Support\Str::limit($hilo->messages->first()?->body, 80) }}</span>
                </span>
                @if ($nuevo)<span class="insignia insignia-amarillo">Nuevo</span>@endif
                <span class="text-xs text-gray-500">{{ $hilo->updated_at->diffForHumans() }}</span>
            </a>
        @empty
            <p class="py-6 text-center text-sm text-gray-500">No hay conversaciones en esta carpeta.</p>
        @endforelse
        <div class="pt-3">{{ $hilos->links() }}</div>
    </div>
@endsection
