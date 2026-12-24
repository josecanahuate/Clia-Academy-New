@extends('layouts.acceso')

@section('content')
    <h1 class="mb-6 text-2xl font-semibold">Cambiar contraseña</h1>

    <form method="POST" action="{{ route('password.actualizar') }}" class="space-y-4" autocomplete="off">
        @csrf @method('PUT')
        <x-app.alertas :errores="false" />
        <x-app.campo nombre="current_password" etiqueta="Contraseña actual" tipo="password" required autocomplete="off" />
        <x-app.campo nombre="password" etiqueta="Nueva contraseña" tipo="password" required autocomplete="off" />
        <x-app.campo nombre="password_confirmation" etiqueta="Confirmar nueva contraseña" tipo="password" required autocomplete="off" />
        <button class="btn btn-primario w-full">Guardar contraseña</button>
    </form>

    @unless ($obligatorio)
        <p class="mt-3 text-center"><a href="{{ route('dashboard') }}" class="text-sm text-gray-500">Volver al panel</a></p>
    @endunless
@endsection
