@props(['nombre'])
@php
    $trazos = [
        'panel' => 'M4 4h6v8H4zM14 4h6v5h-6zM14 13h6v7h-6zM4 16h6v4H4z',
        'calendario' => 'M4 6h16v14H4zM4 10h16M8 3v4M16 3v4',
        'prueba' => 'M9 4h6v3H9zM15 5h3v15H6V5h3M9 13l2 2 4-4',
        'firma' => 'M4 20h16M6 15l9-9 3 3-9 9H6z',
        'documento' => 'M6 3h8l4 4v14H6zM14 3v4h4M9 12h6M9 16h6',
        'birrete' => 'M2 9l10-5 10 5-10 5zM6 11v5c3 3 9 3 12 0v-5M22 9v6',
        'barras' => 'M5 20V10M12 20V4M19 20v-7',
        'pago' => 'M3 6h18v12H3zM3 10h18M7 15h4',
        'lista' => 'M8 6h12M8 12h12M8 18h12M4 6h.01M4 12h.01M4 18h.01',
        'correo' => 'M3 6h18v12H3zM3 7l9 6 9-6',
        'redactar' => 'M12 5H5v14h14v-7M9 12l9-9 3 3-9 9H9z',
        'sol' => 'M12 8a4 4 0 100 8 4 4 0 000-8zM12 2v2M12 20v2M2 12h2M20 12h2M5 5l1.5 1.5M17.5 17.5L19 19M19 5l-1.5 1.5M6.5 17.5L5 19',
        'usuarios' => 'M9 11a4 4 0 100-8 4 4 0 000 8zM2 21c0-4 3-6 7-6s7 2 7 6M17 11a3.5 3.5 0 000-7M19 15c2 1 3 3 3 6',
        'info' => 'M12 3a9 9 0 100 18 9 9 0 000-18zM12 11v5M12 8h.01',
        'imagen' => 'M4 5h16v14H4zM4 16l5-5 4 4 2-2 5 5M15 9h.01',
        'menu' => 'M4 6h16M4 12h16M4 18h16',
        'campana' => 'M6 9a6 6 0 0112 0c0 6 2 7 2 8H4c0-1 2-2 2-8M10 20a2 2 0 004 0',
    ];
@endphp
<svg {{ $attributes->merge(['class' => 'h-5 w-5 shrink-0']) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="{{ $trazos[$nombre] }}"/></svg>
