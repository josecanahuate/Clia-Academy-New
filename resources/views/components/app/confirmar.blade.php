{{-- Modal de confirmación de los formularios con data-confirmar (ver resources/js/app.js). --}}
<div x-data="confirmacion" x-on:confirmar.window="abrir($event.detail)" x-on:keydown.escape.window="cerrar()">
    <div x-show="abierto" x-cloak class="fixed inset-0 z-70 flex items-center justify-center bg-black/40 p-4 print:hidden" @mousedown.self="cerrar()">
        <div class="w-full max-w-md rounded-xl bg-white p-6 shadow-xl" role="alertdialog" aria-modal="true" aria-labelledby="confirmar-titulo">
            <h2 id="confirmar-titulo" class="titulo-seccion" x-text="titulo"></h2>
            <p class="mt-2 text-sm text-gray-600" x-text="mensaje"></p>
            <div class="mt-6 flex justify-end gap-2">
                <button type="button" class="btn btn-secundario" x-ref="cancelar" @click="cerrar()">Cancelar</button>
                <button type="button" class="btn" :class="peligro ? 'border-error-600 bg-error-600 text-white hover:bg-error-700' : 'btn-primario'" x-text="boton" @click="aceptar()"></button>
            </div>
        </div>
    </div>
</div>
