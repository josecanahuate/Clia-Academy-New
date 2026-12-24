@extends('layouts.app')

@section('content')
    <p class="text-sm text-gray-500">Al cambiar un logo aquí se actualiza en todo el sistema (PNG, JPG o WEBP, máx. 2 MB).</p>
    <div class="grid gap-5 lg:grid-cols-3">
        @foreach ($logos as $clave => $logo)
            <section class="tarjeta space-y-3">
                <h2 class="titulo-seccion">{{ $logo['etiqueta'] }}</h2>
                <img src="{{ \App\Models\Ajuste::logo($clave) }}" alt="{{ $logo['etiqueta'] }}" class="h-32 w-full rounded-lg border border-gray-100 object-contain p-2">
                <form method="POST" action="{{ route('admin.logos.update', $clave) }}" enctype="multipart/form-data" class="space-y-2" data-en-linea>
                    @csrf @method('PUT')
                    <input type="file" name="imagen" accept="image/png,image/jpeg,image/webp" required class="campo">
                    <button class="btn btn-primario w-full">Cambiar</button>
                </form>
                <form method="POST" action="{{ route('admin.logos.destroy', $clave) }}" data-confirmar="¿Restaurar el logo original?">
                    @csrf @method('DELETE')
                    <button class="btn btn-secundario w-full">Restaurar original</button>
                </form>
            </section>
        @endforeach
    </div>
@endsection
