@props(['anios' => null, 'anio' => 'todos', 'grados' => null, 'buscar' => true, 'fechas' => false])
<form method="GET" class="tarjeta flex flex-wrap items-end gap-3">
    @if ($buscar)
        <div class="min-w-48 flex-1">
            <label class="etiqueta" for="f_buscar">Nombre</label>
            <input id="f_buscar" type="search" name="buscar" value="{{ request('buscar') }}" maxlength="100" placeholder="Buscar por nombre o correo" class="campo">
        </div>
    @endif
    @if ($anios !== null)
        <div>
            <label class="etiqueta" for="f_anio">Año</label>
            <select id="f_anio" name="anio" class="campo">
                <option value="todos">Todos</option>
                @foreach ($anios as $a)
                    <option value="{{ $a }}" @selected((string) $anio === (string) $a)>{{ $a }}</option>
                @endforeach
            </select>
        </div>
    @endif
    @if ($grados !== null)
        <div>
            <label class="etiqueta" for="f_grado">Grado</label>
            <select id="f_grado" name="grado" class="campo">
                <option value="">Todos</option>
                @foreach ($grados as $g)
                    <option value="{{ $g->id }}" @selected((int) request('grado') === $g->id)>{{ $g->nombre_grado }}</option>
                @endforeach
            </select>
        </div>
    @endif
    @if ($fechas)
        <div><label class="etiqueta" for="f_desde">Desde</label><input id="f_desde" type="date" name="desde" value="{{ request('desde') }}" class="campo"></div>
        <div><label class="etiqueta" for="f_hasta">Hasta</label><input id="f_hasta" type="date" name="hasta" value="{{ request('hasta') }}" class="campo"></div>
    @endif
    {{ $slot }}
    <button class="btn btn-primario">Filtrar</button>
    <a href="{{ url()->current() }}" class="btn btn-secundario">Limpiar</a>
</form>
