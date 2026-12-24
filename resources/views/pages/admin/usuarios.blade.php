@extends('layouts.app')

@section('content')
    <x-app.filtros fechas :anios="$anios" :anio="request('anio', 'todos')">
        <div>
            <label class="etiqueta" for="f_activo">Acceso</label>
            <select id="f_activo" name="activo" class="campo">
                <option value="">Todos</option>
                <option value="1" @selected(request('activo') === '1')>Activos</option>
                <option value="0" @selected(request('activo') === '0')>Inactivos</option>
            </select>
        </div>
    </x-app.filtros>

    @php $nuevo = ['url' => route('admin.usuarios.store'), 'put' => false, 'name' => '', 'apellido' => '', 'telefono' => '', 'email' => '', 'grado_id' => '', 'anio_matricula' => $entrante, 'rol' => 'Estudiante', 'propio' => false, 'rolFijo' => false]; @endphp
    <div class="flex flex-wrap items-center justify-between gap-3">
        <button type="button" class="btn btn-primario" x-data @click="$dispatch('abrir-usuario', @js($nuevo))">Nuevo usuario</button>
        <x-app.exportar ruta="admin.usuarios.exportar" />
    </div>

    <x-app.tabla :paginador="$usuarios">
        <thead><tr><th>Nombre completo</th><th>Correo</th><th>Grado</th><th>Año matriculado</th><th>Rol</th><th>Acceso</th><th>Creado</th><th>Acciones</th></tr></thead>
        <tbody>
            @forelse ($usuarios as $u)
                @php $propio = $u->is(auth()->user()); @endphp
                <tr>
                    <td class="font-medium">{{ $u->nombreCompleto() }}</td>
                    <td>{{ $u->email }}</td>
                    <td>{{ $u->grado?->nombre_grado ?? '—' }}</td>
                    <td>{{ $u->anio_matricula ?? '—' }}</td>
                    <td>{{ $u->roles->first()?->name }}</td>
                    <td><span class="insignia {{ $u->activo ? 'insignia-verde' : 'insignia-rojo' }}">{{ $u->activo ? 'Activo' : 'Inactivo' }}</span></td>
                    <td>{{ $u->created_at?->format('d/m/Y') }}</td>
                    <td>
                        <div class="flex min-w-60 flex-wrap gap-1.5">
                            <button type="button" class="btn btn-secundario btn-sm" x-data @click="$dispatch('abrir-usuario', @js([
                                'url' => route('admin.usuarios.update', $u), 'put' => true, 'name' => $u->name, 'apellido' => $u->apellido, 'telefono' => $u->telefono,
                                'email' => $u->email, 'grado_id' => $u->grado_id, 'anio_matricula' => $u->anio_matricula, 'rol' => $u->roles->first()?->name, 'propio' => $propio, 'rolFijo' => $u->hasRole('Estudiante'),
                            ]))">Editar</button>
                            @unless ($propio)
                                <form method="POST" action="{{ route('admin.usuarios.restablecer', $u) }}" data-carga-popup data-titulo="Restablecer contraseña" data-boton="Restablecer" data-confirmar="¿Restablecer la contraseña de {{ $u->nombreCompleto() }}? Recibirá una contraseña temporal por correo y deberá cambiarla al entrar.">
                                    @csrf @method('PATCH')
                                    <button class="btn btn-secundario btn-sm">Restablecer clave</button>
                                </form>
                                <form method="POST" action="{{ route('admin.usuarios.estado', $u) }}" data-carga-popup @if ($u->activo) data-titulo="Desactivar usuario" data-boton="Desactivar" data-peligro data-confirmar="¿Desactivar a {{ $u->nombreCompleto() }}? No podrá entrar al sistema hasta que lo active de nuevo." @endif>
                                    @csrf @method('PATCH')
                                    <button class="btn btn-secundario btn-sm">{{ $u->activo ? 'Desactivar' : 'Activar' }}</button>
                                </form>
                                @can('delete', $u)
                                    <form method="POST" action="{{ route('admin.usuarios.destroy', $u) }}" data-carga-popup data-titulo="Eliminar usuario" data-boton="Eliminar" data-peligro data-confirmar="Se eliminarán DEFINITIVAMENTE el usuario {{ $u->nombreCompleto() }}, sus formularios, pruebas, mensajes y archivos. ¿Continuar?">
                                        @csrf @method('DELETE')
                                        <button class="btn btn-peligro btn-sm">Eliminar</button>
                                    </form>
                                @endcan
                            @endunless
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center text-gray-500">No se encontraron usuarios.</td></tr>
            @endforelse
        </tbody>
    </x-app.tabla>

    <x-app.modal nombre="usuario" titulo="Usuario" ancho="max-w-2xl">
        {{-- Editar muestra la ventana "Procesando"; crear, la animación en el botón. --}}
        <form method="POST" :action="d.url" :data-carga-popup="d.put ? 'si' : false" class="grid gap-4 sm:grid-cols-2">
            @csrf
            <template x-if="d.put"><input type="hidden" name="_method" value="PUT"></template>
            <div><label class="etiqueta">Nombre del estudiante</label><input name="name" class="campo" required maxlength="100" :value="d.name"></div>
            <div><label class="etiqueta">Apellido</label><input name="apellido" class="campo" required maxlength="100" :value="d.apellido"></div>
            <div><label class="etiqueta">Teléfono</label><input name="telefono" class="campo" required maxlength="20" :value="d.telefono"></div>
            <div><label class="etiqueta">Correo del acudiente</label><input type="email" name="email" class="campo" required maxlength="150" :value="d.email"></div>
            <div>
                <label class="etiqueta">Rol</label>
                <select name="rol" class="campo" x-model="d.rol" :disabled="d.propio || d.rolFijo">
                    <option value="Estudiante">Estudiante</option>
                    <option value="Administrador">Administrador</option>
                </select>
                <template x-if="d.propio || d.rolFijo"><input type="hidden" name="rol" :value="d.rol"></template>
            </div>
            <div>
                <label class="etiqueta">Grado</label>
                <select name="grado_id" class="campo" :required="d.rol === 'Estudiante'" x-init="$nextTick(() => $el.value = d.grado_id ?? '')">
                    <option value="">Sin grado</option>
                    @foreach ($grados as $g)<option value="{{ $g->id }}">{{ $g->nombre_grado }}</option>@endforeach
                </select>
            </div>
            <div><label class="etiqueta">Año a matricular</label><input type="number" name="anio_matricula" class="campo" min="2020" max="2100" :required="d.rol === 'Estudiante'" :value="d.anio_matricula"></div>
            <p class="text-xs text-gray-500 sm:col-span-2" x-show="!d.put">La contraseña temporal (nombre + apellido + lubich$ + año actual) se envía por correo y deberá cambiarse en el primer ingreso.</p>
            <button class="btn btn-primario sm:col-span-2">Guardar</button>
        </form>
    </x-app.modal>
@endsection
