@extends('layouts.app')

@section('content')
    <form method="POST" action="{{ route('notificaciones.leer-todas') }}" class="flex justify-end">
        @csrf
        <button class="btn btn-secundario">Marcar todas como leídas</button>
    </form>
    <div class="tarjeta divide-y divide-gray-100">
        @forelse ($notificaciones as $aviso)
            <div class="flex items-center justify-between gap-3 py-3">
                <a href="{{ route('notificaciones.abrir', $aviso->id) }}" class="min-w-0 flex-1">
                    <p @class(['text-sm', 'font-semibold' => ! $aviso->read_at])>
                        {{ $aviso->data['titulo'] }} @unless ($aviso->read_at)<span class="insignia insignia-amarillo">Nueva</span>@endunless
                    </p>
                    <p class="text-xs text-gray-500">{{ $aviso->data['mensaje'] }} · {{ $aviso->created_at->diffForHumans() }}</p>
                </a>
                <form method="POST" action="{{ route('notificaciones.destroy', $aviso->id) }}">
                    @csrf @method('DELETE')
                    <button class="btn btn-secundario btn-sm">Quitar</button>
                </form>
            </div>
        @empty
            <p class="py-6 text-center text-sm text-gray-500">No tiene notificaciones.</p>
        @endforelse
        <div class="pt-3">{{ $notificaciones->links() }}</div>
    </div>
@endsection
