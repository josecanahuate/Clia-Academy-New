@extends('layouts.app')

@section('content')
    @include('pages.mensajes._pestanas')
    <form method="POST" action="{{ route('mensajes.store') }}" enctype="multipart/form-data" class="tarjeta max-w-3xl space-y-4" data-en-linea>
        @csrf
        <div>
            <label class="etiqueta" for="destinatarios">Para <span class="text-error-600">*</span></label>
            <select id="destinatarios" name="destinatarios[]" multiple required size="6" class="campo">
                @foreach ($destinatarios as $d)
                    <option value="{{ $d->id }}" @selected(in_array($d->id, old('destinatarios', [])))>{{ $d->nombreCompleto() }}</option>
                @endforeach
            </select>
            <p class="mt-1 text-xs text-gray-500">Use Ctrl para elegir varios. Cada uno recibe una conversación privada.</p>
        </div>
        <x-app.campo nombre="asunto" etiqueta="Asunto" required maxlength="150" />
        <x-app.campo nombre="mensaje" etiqueta="Mensaje" tipo="textarea" rows="6" required maxlength="5000" />
        @can('admin.mensajeria.archivos')
            <div><label class="etiqueta">Adjuntos (hasta 4; PDF o imagen de máx. 5 MB)</label><input type="file" name="archivos[]" multiple accept=".pdf,.png,.jpg,.jpeg" class="campo"></div>
        @endcan
        <button class="btn btn-primario">Enviar</button>
    </form>
@endsection
