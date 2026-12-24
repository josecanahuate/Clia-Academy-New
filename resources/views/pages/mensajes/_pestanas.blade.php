<div class="flex flex-wrap gap-2">
    <a href="{{ route('mensajes.create') }}" class="btn btn-primario">Redactar</a>
    @foreach (\App\Http\Controllers\MensajeController::CARPETAS as $clave => $texto)
        <a href="{{ route('mensajes.index', $clave) }}" class="btn {{ ($carpeta ?? null) === $clave ? 'btn-secundario border-brand-500 text-brand-600' : 'btn-secundario' }}">{{ $texto }}</a>
    @endforeach
</div>
