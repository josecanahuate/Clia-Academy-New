@props(['paginador' => null])
<div class="tarjeta">
    <div class="overflow-x-auto">
        <table class="tabla">{{ $slot }}</table>
    </div>
    @if ($paginador?->hasPages())
        <div class="mt-4">{{ $paginador->links() }}</div>
    @endif
</div>
