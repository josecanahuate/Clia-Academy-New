@extends('layouts.base')

@section('body')
    @php
        $usuario = auth()->user();
        $sinLeer = $usuario->unreadNotifications()->count();
        $recientes = $usuario->notifications()->limit(5)->get();
        $mensajesNuevos = $usuario->threadsWithNewMessages()->count();
    @endphp

    <div x-data class="min-h-screen">
        <div x-show="$store.menu.movil" x-cloak @click="$store.menu.movil = false" class="fixed inset-0 z-40 bg-black/40 xl:hidden"></div>

        <aside class="menu-lateral fixed inset-y-0 left-0 z-50 flex w-64 -translate-x-full flex-col border-r border-gray-200 bg-white transition-transform duration-200 xl:translate-x-0"
            :class="{ 'max-xl:translate-x-0': $store.menu.movil }">
            <a href="{{ route('dashboard') }}" class="flex h-20 items-center justify-center border-b border-gray-100 px-4">
                <img src="{{ \App\Models\Ajuste::logo('logo_principal') }}" alt="Chiara Lubich Academy" class="max-h-14 max-w-full object-contain">
            </a>
            <nav class="flex-1 space-y-5 overflow-y-auto p-3">
                @foreach (\App\Helpers\MenuHelper::grupos($usuario) as $grupo => $items)
                    <div>
                        <p class="mb-1 px-3 text-xs font-semibold tracking-wide text-gray-400 uppercase">{{ $grupo }}</p>
                        @foreach ($items as [$nombre, $ruta, $icono])
                            @php
                                $activo = str_ends_with($ruta, '.index') && $ruta !== 'mensajes.index'
                                    ? request()->routeIs(\Illuminate\Support\Str::beforeLast($ruta, '.').'.*')
                                    : request()->routeIs($ruta);
                            @endphp
                            <a href="{{ route($ruta) }}" @class(['enlace-menu', 'activo' => $activo])>
                                <x-app.icono :nombre="$icono" />
                                <span class="flex-1">{{ $nombre }}</span>
                                @if ($ruta === 'mensajes.index' && $mensajesNuevos)
                                    <span class="insignia insignia-amarillo">{{ $mensajesNuevos }}</span>
                                @endif
                            </a>
                        @endforeach
                    </div>
                @endforeach
            </nav>
        </aside>

        <div class="contenido-principal transition-[padding] duration-200 xl:pl-64">
            <header class="sticky top-0 z-30 flex h-16 items-center justify-between border-b border-gray-200 bg-white px-4 md:px-6">
                <button type="button" class="btn btn-secundario px-2.5" @click="$store.menu.alternar()" aria-label="Abrir o cerrar el menú">
                    <x-app.icono nombre="menu" />
                </button>

                <div class="flex items-center gap-2">
                    <div class="relative" x-data="{ abierto: false }" @click.outside="abierto = false">
                        <button type="button" class="btn btn-secundario relative px-2.5" @click="abierto = !abierto" aria-label="Notificaciones">
                            <x-app.icono nombre="campana" />
                            @if ($sinLeer)
                                <span class="absolute -top-1.5 -right-1.5 rounded-full bg-acento-500 px-1.5 text-xs font-semibold text-white">{{ $sinLeer }}</span>
                            @endif
                        </button>
                        <div x-show="abierto" x-cloak class="absolute right-0 mt-2 w-80 max-w-[85vw] rounded-xl border border-gray-200 bg-white shadow-lg">
                            <div class="flex items-center justify-between border-b border-gray-100 px-4 py-2.5">
                                <span class="titulo-seccion">Notificaciones</span>
                                @if ($sinLeer)
                                    <form method="POST" action="{{ route('notificaciones.leer-todas') }}">
                                        @csrf
                                        <button class="cursor-pointer text-xs text-brand-600">Marcar leídas</button>
                                    </form>
                                @endif
                            </div>
                            @forelse ($recientes as $aviso)
                                <a href="{{ route('notificaciones.abrir', $aviso->id) }}" class="block border-b border-gray-50 px-4 py-2.5 hover:bg-gray-50">
                                    <p @class(['text-sm', 'font-semibold' => ! $aviso->read_at])>{{ $aviso->data['titulo'] }}</p>
                                    <p class="text-xs text-gray-500">{{ $aviso->data['mensaje'] }} · {{ $aviso->created_at->diffForHumans() }}</p>
                                </a>
                            @empty
                                <p class="px-4 py-6 text-center text-sm text-gray-500">No tiene notificaciones.</p>
                            @endforelse
                            <a href="{{ route('notificaciones.index') }}" class="block px-4 py-2.5 text-center text-sm font-medium text-brand-600">Ver todas</a>
                        </div>
                    </div>

                    <div class="relative" x-data="{ abierto: false }" @click.outside="abierto = false">
                        <button type="button" class="flex cursor-pointer items-center gap-2 rounded-lg px-2 py-1 hover:bg-gray-50" @click="abierto = !abierto">
                            <span class="flex h-9 w-9 items-center justify-center rounded-full bg-brand-500 text-sm font-semibold text-white">{{ mb_strtoupper(mb_substr($usuario->name, 0, 1).mb_substr($usuario->apellido, 0, 1)) }}</span>
                            <span class="hidden text-left sm:block">
                                <span class="block text-sm font-medium">{{ $usuario->nombreCompleto() }}</span>
                                <span class="block text-xs text-gray-500">{{ $usuario->getRoleNames()->first() }}</span>
                            </span>
                        </button>
                        <div x-show="abierto" x-cloak class="absolute right-0 mt-2 w-52 rounded-xl border border-gray-200 bg-white p-2 shadow-lg">
                            <a href="{{ route('perfil') }}" class="enlace-menu">Mi perfil</a>
                            <a href="{{ route('password.cambiar') }}" class="enlace-menu">Cambiar contraseña</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button class="enlace-menu w-full cursor-pointer text-error-700">Cerrar sesión</button>
                            </form>
                        </div>
                    </div>
                </div>
            </header>

            <main class="mx-auto max-w-(--breakpoint-2xl) space-y-5 p-4 md:p-6">
                <h1 class="text-xl font-semibold">{{ $title ?? '' }}</h1>
                <x-app.alertas />
                @yield('content')
            </main>
        </div>
        <x-app.confirmar />
    </div>
@endsection
