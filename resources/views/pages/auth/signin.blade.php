@extends('layouts.acceso')

@section('content')
    <h1 class="text-2xl font-semibold">Iniciar Sesión</h1>
    <p class="mt-1 mb-6 text-sm text-gray-500">Introduzca su correo electrónico y su contraseña.</p>

    <form method="POST" action="{{ route('login.store') }}" class="space-y-4" autocomplete="off">
        @csrf
        <x-app.alertas :errores="false" />
        <x-app.campo nombre="email" etiqueta="Correo" tipo="email" required autofocus autocomplete="off" maxlength="150" />
        <div x-data="{ ver: false }">
            <label for="password" class="etiqueta">Contraseña</label>
            <div class="relative">
                <input id="password" name="password" :type="ver ? 'text' : 'password'" type="password" required maxlength="255" autocomplete="off" class="campo pr-20">
                <button type="button" @click="ver = !ver" class="absolute inset-y-0 right-3 cursor-pointer text-xs text-gray-500" x-text="ver ? 'Ocultar' : 'Mostrar'">Mostrar</button>
            </div>
        </div>
        <button class="btn btn-primario w-full">Entrar</button>
        <p class="text-center text-xs text-gray-500">¿Olvidó su contraseña? Solicite el restablecimiento a administración.</p>
    </form>
@endsection
