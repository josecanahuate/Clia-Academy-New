@props(['nombre', 'etiqueta', 'tipo' => 'text', 'valor' => null, 'opciones' => null, 'vacio' => 'Seleccione'])
@php
    $id = 'c_'.$nombre.'_'.uniqid();
    $actual = old($nombre, $valor);
    $requerido = $attributes->has('required');
@endphp
<div>
    <label for="{{ $id }}" class="etiqueta">{{ $etiqueta }} @if ($requerido)<span class="text-error-600">*</span>@endif</label>
    @if ($opciones !== null)
        <select id="{{ $id }}" name="{{ $nombre }}" {{ $attributes->merge(['class' => 'campo']) }}>
            <option value="">{{ $vacio }}</option>
            @foreach ($opciones as $clave => $texto)
                <option value="{{ $clave }}" @selected((string) $actual === (string) $clave)>{{ $texto }}</option>
            @endforeach
        </select>
    @elseif ($tipo === 'textarea')
        <textarea id="{{ $id }}" name="{{ $nombre }}" rows="3" {{ $attributes->merge(['class' => 'campo']) }}>{{ $actual }}</textarea>
    @else
        <input id="{{ $id }}" type="{{ $tipo }}" name="{{ $nombre }}" value="{{ in_array($tipo, ['password', 'file']) ? '' : $actual }}" {{ $attributes->merge(['class' => 'campo']) }}>
    @endif
    @error($nombre)<p class="mt-1 text-xs text-error-600">{{ $message }}</p>@enderror
</div>
