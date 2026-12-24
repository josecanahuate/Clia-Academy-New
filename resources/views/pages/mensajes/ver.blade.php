@extends('layouts.app')

@section('content')
    @include('pages.mensajes._pestanas')
    <div class="flex justify-end gap-2">
        @if ($enPapelera)
            <form method="POST" action="{{ route('mensajes.restaurar', $hilo->id) }}">@csrf @method('PUT')<button class="btn btn-secundario">Restaurar</button></form>
            <form method="POST" action="{{ route('mensajes.destroy', $hilo->id) }}" data-titulo="Eliminar" data-boton="Eliminar" data-peligro data-confirmar="¿Eliminar definitivamente esta conversación?">@csrf @method('DELETE')<button class="btn btn-peligro">Eliminar definitivamente</button></form>
        @else
            <form method="POST" action="{{ route('mensajes.papelera', $hilo->id) }}">@csrf @method('DELETE')<button class="btn btn-secundario">Mover a la papelera</button></form>
        @endif
    </div>

    @foreach ($mensajes as $m)
        <article @class(['tarjeta max-w-3xl', 'ml-auto border-brand-200' => $m->user_id === auth()->id()])>
            <div class="mb-2 flex justify-between gap-3 text-xs text-gray-500">
                <strong class="text-gray-700">{{ $m->user?->nombreCompleto() }}</strong>
                <span>{{ $m->created_at->format('d/m/Y H:i') }}</span>
            </div>
            <p class="text-sm break-words whitespace-pre-line">{{ $m->body }}</p>
            @foreach ($adjuntos[$m->id] ?? [] as $a)
                <a href="{{ route('mensajes.adjunto', $a) }}" class="mt-2 mr-2 inline-block text-sm text-brand-600">📎 {{ $a->nombre_archivo }}</a>
            @endforeach
        </article>
    @endforeach

    @unless ($enPapelera)
        <form method="POST" action="{{ route('mensajes.responder', $hilo->id) }}" enctype="multipart/form-data" class="tarjeta max-w-3xl space-y-3" data-en-linea>
            @csrf
            <x-app.campo nombre="mensaje" etiqueta="Responder" tipo="textarea" required maxlength="5000" />
            @can('admin.mensajeria.archivos')<input type="file" name="archivos[]" multiple accept=".pdf,.png,.jpg,.jpeg" class="campo">@endcan
            <button class="btn btn-primario">Enviar respuesta</button>
        </form>
    @endunless
@endsection
