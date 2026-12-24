@props(['ruta'])
<div class="flex justify-end gap-2">
    @foreach (['excel' => 'Excel', 'pdf' => 'PDF', 'imprimir' => 'Imprimir'] as $formato => $texto)
        <a href="{{ route($ruta, ['formato' => $formato] + request()->query()) }}" class="btn btn-secundario btn-sm" @if ($formato === 'imprimir') target="_blank" @endif>{{ $texto }}</a>
    @endforeach
</div>
