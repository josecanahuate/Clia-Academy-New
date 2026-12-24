@extends('layouts.base')

@section('body')
    <div class="flex min-h-screen">
        <div class="hidden w-1/2 flex-col items-center justify-center gap-5 bg-brand-500 p-12 text-white lg:flex">
            <div class="rounded-2xl bg-white p-4">
                <img src="{{ \App\Models\Ajuste::logo('logo_principal') }}" alt="Chiara Lubich Academy" class="h-28 w-28 object-contain">
            </div>
            <p class="max-w-sm text-center text-lg">Sistema de Matrícula Estudiantil de Educación Preescolar y Básica</p>
        </div>
        <div class="flex w-full flex-col items-center justify-center p-6 lg:w-1/2">
            <div class="w-full max-w-sm">
                {{-- En pantallas grandes el logo se muestra en el panel izquierdo. --}}
                <img src="{{ \App\Models\Ajuste::logo('logo_principal') }}" alt="Chiara Lubich Academy" class="mx-auto mb-8 max-h-24 object-contain lg:hidden">
                @yield('content')
            </div>
        </div>
    </div>
@endsection
