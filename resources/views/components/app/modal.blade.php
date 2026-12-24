@props(['nombre', 'titulo', 'ancho' => 'max-w-lg'])
<div x-data="{ abierto: false, d: {} }" x-on:abrir-{{ $nombre }}.window="d = $event.detail || {}; abierto = true" x-on:keydown.escape.window="abierto = false">
    <template x-if="abierto">
        <div class="fixed inset-0 z-60 flex items-start justify-center overflow-y-auto bg-black/40 p-4" @mousedown.self="abierto = false">
            <div class="my-8 w-full {{ $ancho }} rounded-xl bg-white p-6 shadow-xl" role="dialog" aria-modal="true">
                <div class="mb-4 flex items-center justify-between">
                    <h2 class="titulo-seccion">{{ $titulo }}</h2>
                    <button type="button" class="cursor-pointer text-2xl leading-none text-gray-400" @click="abierto = false" aria-label="Cerrar">&times;</button>
                </div>
                {{ $slot }}
            </div>
        </div>
    </template>
</div>
