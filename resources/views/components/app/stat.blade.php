@props(['titulo', 'valor', 'href' => null])
<{{ $href ? 'a' : 'div' }} @if ($href) href="{{ $href }}" @endif class="tarjeta block border-l-4 border-l-brand-500 {{ $href ? 'hover:bg-gray-50' : '' }}">
    <p class="text-sm text-gray-500">{{ $titulo }}</p>
    <p class="mt-1 text-2xl font-semibold">{{ $valor }}</p>
</{{ $href ? 'a' : 'div' }}>
