<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Matrícula' }} | Chiara Lubich Academy</title>
    <link rel="icon" href="{{ \App\Models\Ajuste::logo('logo_icono') }}">
    {{-- Antes de pintar: evita que el menú aparezca deslizándose en cada pantalla. --}}
    <script>if (localStorage.getItem('menu') === 'cerrado') document.documentElement.classList.add('menu-cerrado');</script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-white text-gray-800">
    @yield('body')
    <div id="procesando" hidden class="fixed inset-0 z-80 flex items-center justify-center bg-white/70 print:hidden" role="status">
        <div class="flex items-center gap-3 rounded-xl border border-gray-200 bg-white px-6 py-4 shadow-lg">
            <span class="h-6 w-6 animate-spin rounded-full border-4 border-brand-100 border-t-brand-500"></span>
            <span class="text-sm font-medium">Procesando…</span>
        </div>
    </div>
    @stack('scripts')
</body>
</html>
