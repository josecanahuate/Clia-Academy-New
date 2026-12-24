@extends('layouts.app')

@section('content')
    @if ($aviso)
        <section class="tarjeta border-l-4 border-l-acento-500 text-sm">
            <h2 class="titulo-seccion mb-2">{{ $aviso->titulo }}</h2>
            @foreach ($aviso->lineas() as $l)
                @if (preg_match('~^(.*?)(https://\S+)$~', $l, $m))
                    <p>{{ $m[1] }} <a href="{{ $m[2] }}" target="_blank" rel="noopener noreferrer" class="text-brand-600 underline">abrir enlace</a></p>
                @else
                    <p>{{ $l }}</p>
                @endif
            @endforeach
        </section>
    @endif

    @can('admin.verano.gestionar')
        <x-app.filtros :buscar="false">
            <div class="min-w-48 flex-1"><label class="etiqueta" for="v_buscar">Grado</label><input id="v_buscar" type="search" name="buscar" value="{{ $buscar }}" class="campo"></div>
        </x-app.filtros>
    @endcan

    @can('admin.verano.gestionar')
        <button type="button" class="btn btn-primario" x-data @click="$dispatch('abrir-verano', { url: @js(route('admin.verano.store')), put: false, grado: '' })">Nuevo informativo</button>
    @endcan

    <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-3">
        @forelse ($cursos as $c)
            @php $url = Storage::disk('public')->url($c->ruta_curso); $esImagen = str_starts_with($c->tipo_archivo, 'image/'); @endphp
            <article class="tarjeta space-y-3">
                <h2 class="titulo-seccion">{{ $c->nombre_grado }}</h2>
                @if ($esImagen)
                    <a href="{{ $url }}" target="_blank"><img src="{{ $url }}" alt="{{ $c->nombre_grado }}" class="h-64 w-full object-contain"></a>
                @else
                    <a href="{{ $url }}" target="_blank" class="flex h-64 items-center justify-center rounded-lg border border-dashed border-gray-300 text-sm text-brand-600">Abrir PDF</a>
                @endif
                <div class="flex flex-wrap gap-2">
                    <a href="{{ $url }}" download="{{ $c->nombre_archivo }}" class="btn btn-secundario btn-sm">Descargar</a>
                    <button type="button" class="btn btn-secundario btn-sm" x-data @click="
                        const v = window.open(@js($url), '_blank'); v.addEventListener('load', () => v.print())">Imprimir</button>
                    @can('admin.verano.gestionar')
                        <button type="button" class="btn btn-secundario btn-sm" x-data @click="$dispatch('abrir-verano', { url: @js(route('admin.verano.update', $c)), put: true, grado: @js($c->nombre_grado) })">Editar</button>
                        <form method="POST" action="{{ route('admin.verano.destroy', $c) }}" data-titulo="Eliminar" data-boton="Eliminar" data-peligro data-confirmar="¿Eliminar este informativo?">@csrf @method('DELETE')<button class="btn btn-peligro btn-sm">Eliminar</button></form>
                    @endcan
                </div>
            </article>
        @empty
            <p class="text-sm text-gray-500">Aún no hay informativos publicados.</p>
        @endforelse
    </div>
    {{ $cursos->links() }}

    @can('admin.verano.gestionar')
        <x-app.modal nombre="verano" titulo="Informativo de verano">
            <form method="POST" :action="d.url" enctype="multipart/form-data" class="space-y-4">
                @csrf
                <template x-if="d.put"><input type="hidden" name="_method" value="PUT"></template>
                <div><label class="etiqueta">Grado(s)</label><input name="nombre_grado" class="campo" maxlength="100" required :value="d.grado" placeholder="Ej. Prekínder"></div>
                <div><label class="etiqueta">Archivo (PDF o imagen, máx. 5 MB)</label><input type="file" name="archivo" accept=".pdf,.png,.jpg,.jpeg" class="campo" :required="!d.put"></div>
                <button class="btn btn-primario w-full">Guardar</button>
            </form>
        </x-app.modal>
    @endcan
@endsection
