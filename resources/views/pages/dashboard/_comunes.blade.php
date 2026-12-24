<img src="{{ \App\Models\Ajuste::logo('logo_banner') }}" alt="Chiara Lubich Academy" class="tarjeta max-h-56 w-full object-contain">

<div class="grid gap-5 lg:grid-cols-2">
    @if ($proceso)
        <section class="tarjeta">
            <h2 class="titulo-seccion mb-4">{{ $proceso->titulo }}</h2>
            <ol class="space-y-3">
                @foreach ($proceso->lineas() as $linea)
                    <li class="flex gap-3 text-sm">
                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-brand-50 text-xs font-semibold text-brand-700">{{ $loop->iteration }}</span>
                        <span>{{ $linea }}</span>
                    </li>
                @endforeach
            </ol>
        </section>
    @endif

    <section class="tarjeta">
        <div class="mb-4 flex items-center justify-between">
            <h2 class="titulo-seccion">Anuncios</h2>
            @can('admin.anuncios.edit')
                <button type="button" class="btn btn-secundario btn-sm" x-data @click="$dispatch('abrir-anuncio', { url: @js(route('admin.anuncios.store')), titulo: '', contenido: '' })">Nuevo anuncio</button>
            @endcan
        </div>
        <div class="grid gap-4 sm:grid-cols-2">
            @forelse ($anuncios as $anuncio)
                <article class="overflow-hidden rounded-lg border border-gray-200">
                    @if ($anuncio->ruta_anuncios)
                        <a href="{{ Storage::disk('public')->url($anuncio->ruta_anuncios) }}" target="_blank">
                            <img src="{{ Storage::disk('public')->url($anuncio->ruta_anuncios) }}" alt="{{ $anuncio->titulo }}" class="h-48 w-full object-cover">
                        </a>
                    @endif
                    <div class="p-3">
                        <p class="font-medium">{{ $anuncio->titulo }}</p>
                        <p class="text-sm text-gray-500">{{ $anuncio->contenido }}</p>
                        @can('admin.anuncios.edit')
                            <div class="mt-2 flex gap-2">
                                <button type="button" class="btn btn-secundario btn-sm" x-data
                                    @click="$dispatch('abrir-anuncio', { url: @js(route('admin.anuncios.update', $anuncio)), put: true, titulo: @js($anuncio->titulo), contenido: @js($anuncio->contenido) })">Editar</button>
                                <form method="POST" action="{{ route('admin.anuncios.destroy', $anuncio) }}" data-titulo="Eliminar" data-boton="Eliminar" data-peligro data-confirmar="¿Eliminar este anuncio?">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-peligro btn-sm">Eliminar</button>
                                </form>
                            </div>
                        @endcan
                    </div>
                </article>
            @empty
                <p class="text-sm text-gray-500">No hay anuncios publicados.</p>
            @endforelse
        </div>
    </section>
</div>

@can('admin.anuncios.edit')
    <x-app.modal nombre="anuncio" titulo="Anuncio">
        <form method="POST" :action="d.url" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <template x-if="d.put"><input type="hidden" name="_method" value="PUT"></template>
            <div><label class="etiqueta">Título</label><input name="titulo" class="campo" maxlength="60" required :value="d.titulo"></div>
            <div><label class="etiqueta">Contenido</label><input name="contenido" class="campo" maxlength="150" :value="d.contenido"></div>
            <div><label class="etiqueta">Imagen (JPG, PNG o WEBP, máx. 2 MB)</label><input type="file" name="imagen" accept="image/*" class="campo"></div>
            <button class="btn btn-primario w-full">Guardar</button>
        </form>
    </x-app.modal>
@endcan
