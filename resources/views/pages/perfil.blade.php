@extends('layouts.app')

@section('content')
    <div class="grid gap-5 lg:grid-cols-3">
        <section class="tarjeta space-y-2 text-sm">
            <p class="text-lg font-semibold">{{ $usuario->nombreCompleto() }}</p>
            <p class="text-gray-500">{{ $usuario->getRoleNames()->first() }}</p>
            @unless ($usuario->esAdministrador())
                <p>Grado: {{ $usuario->grado?->nombre_grado ?? '—' }}</p>
                <p>Año a matricular: {{ $usuario->anio_matricula ?? '—' }}</p>
            @endunless
            @if ($usuario->esAdministrador())
                <a href="{{ route('password.cambiar') }}" class="btn btn-secundario">Cambiar contraseña</a>
            @endif
        </section>


        <form method="POST" action="{{ route('perfil.update') }}" class="tarjeta grid gap-4 sm:grid-cols-2 lg:col-span-2" data-en-linea>
            @csrf @method('PATCH')
            @if ($usuario->esAdministrador())
                <x-app.campo nombre="name" etiqueta="Nombre" :valor="$usuario->name" required maxlength="100" />
                <x-app.campo nombre="apellido" etiqueta="Apellido" :valor="$usuario->apellido" required maxlength="100" />
            @endif
            <x-app.campo nombre="email" etiqueta="Correo" tipo="email" :valor="$usuario->email" required maxlength="150" />
            <x-app.campo nombre="telefono" etiqueta="Teléfono" :valor="$usuario->telefono" required maxlength="20" />
            {{-- <x-app.campo nombre="current_password" etiqueta="Contraseña actual (para confirmar)" tipo="password" required autocomplete="current-password" /> --}}
            <div class="sm:col-span-2"><button class="btn btn-primario">Guardar cambios</button></div>
        </form>
    </div>
@endsection
