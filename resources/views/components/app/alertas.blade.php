@props(['errores' => true])
@foreach (['success' => 'border-success-200 bg-success-50 text-success-700', 'warning' => 'border-acento-200 bg-acento-50 text-acento-700'] as $tipo => $clases)
    @if (session($tipo))
        {{-- El aviso de éxito se quita solo; las advertencias se quedan (pueden traer una contraseña). --}}
        <div class="rounded-lg border px-4 py-3 text-sm {{ $clases }}" role="status" @if ($tipo === 'success') x-data="{ visible: true }" x-init="setTimeout(() => visible = false, 3000)" x-show="visible" x-transition.opacity @endif>{{ session($tipo) }}</div>
    @endif
@endforeach
@if ($errores && $errors->any())
    <div class="rounded-lg border border-error-200 bg-error-50 px-4 py-3 text-sm text-error-700" role="alert">
        <p class="font-medium">Revise lo siguiente:</p>
        <ul class="list-inside list-disc">
            @foreach (collect($errors->all())->unique() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
