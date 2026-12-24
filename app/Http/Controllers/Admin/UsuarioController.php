<?php

namespace App\Http\Controllers\Admin;

use App\Enums\EstadoMatricula;
use App\Events\UsuarioCreado;
use App\Http\Controllers\Controller;
use App\Http\Requests\UsuarioRequest;
use App\Models\Grado;
use App\Models\User;
use App\Services\Credenciales;
use App\Support\CicloEscolar;
use App\Support\Clave;
use App\Support\Exportar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class UsuarioController extends Controller
{
    public function index(Request $request)
    {
        return view('pages.admin.usuarios', [
            'title' => 'Usuarios',
            'usuarios' => $this->consulta($request)->paginate(10)->withQueryString(),
            'grados' => Grado::orderBy('id')->get(),
            'anios' => User::aniosDisponibles(),
            'entrante' => CicloEscolar::entrante(),
        ]);
    }

    public function exportar(Request $request, string $formato)
    {
        return Exportar::listado($formato, 'Listado de usuarios',
            ['Nombre completo', 'Correo', 'Teléfono', 'Grado', 'Año matriculado', 'Rol', 'Estado', 'Creado'],
            $this->consulta($request)->get()->map(fn (User $u) => [
                $u->nombreCompleto(), $u->email, $u->telefono, $u->grado?->nombre_grado, $u->anio_matricula,
                $u->getRoleNames()->first(), $u->activo ? 'Activo' : 'Inactivo', $u->created_at?->format('d/m/Y'),
            ]));
    }

    public function store(UsuarioRequest $request)
    {
        $datos = $request->safe()->except('rol');
        $clave = Clave::temporal($datos['name'], $datos['apellido']);

        $usuario = DB::transaction(function () use ($request, $datos, $clave) {
            $usuario = User::create($datos + [
                'password' => $clave,
                'estado_id' => EstadoMatricula::Registrado->value,
                'must_change_password' => true,
            ]);
            $usuario->assignRole($request->validated('rol'));

            return $usuario;
        });

        if ($request->validated('rol') === 'Estudiante') {
            UsuarioCreado::dispatch($usuario);
        }

        return back()->with(...$this->resultado($usuario, $clave, 'Usuario creado', Credenciales::enviar($usuario, $clave)));
    }

    public function update(UsuarioRequest $request, User $usuario)
    {
        $rol = $request->validated('rol');

        if (! $usuario->hasRole($rol)) {
            Gate::authorize('changeRole', $usuario);
        }

        DB::transaction(function () use ($request, $usuario, $rol) {
            $usuario->update($request->safe()->except('rol'));
            $usuario->syncRoles([$rol]); // Un usuario solo tiene un rol.
        });

        return back()->with('success', 'Usuario actualizado.');
    }

    public function estado(User $usuario)
    {
        Gate::authorize('toggle', $usuario);
        $usuario->update(['activo' => ! $usuario->activo]);

        return back()->with('success', $usuario->activo ? 'Usuario activado.' : 'Usuario desactivado.');
    }

    public function restablecer(User $usuario)
    {
        Gate::authorize('toggle', $usuario); // No sobre la propia cuenta.
        $clave = Clave::temporal($usuario->name, $usuario->apellido);
        $usuario->update(['password' => $clave, 'must_change_password' => true]);

        return back()->with(...$this->resultado($usuario, $clave, 'Contraseña restablecida', Credenciales::enviar($usuario, $clave, true)));
    }

    public function destroy(User $usuario)
    {
        Gate::authorize('delete', $usuario);
        $usuario->delete();

        return back()->with('success', 'Usuario y todos sus datos y archivos eliminados.');
    }

    private function resultado(User $usuario, string $clave, string $accion, bool $enviado): array
    {
        return $enviado
            ? ['success', "$accion. Las credenciales se enviaron a {$usuario->email}."]
            : ['warning', "$accion, pero NO se pudo enviar el correo. Entregue esta contraseña temporal: $clave"];
    }

    private function consulta(Request $request)
    {
        $f = $request->validate([
            'anio' => ['nullable', 'string', 'max:5'], 'buscar' => ['nullable', 'string', 'max:100'],
            'desde' => ['nullable', 'date'], 'hasta' => ['nullable', 'date'], 'activo' => ['nullable', 'in:0,1'],
        ]);

        return User::query()->with(['grado', 'roles'])->filtrar($f)
            ->when(isset($f['activo']), fn ($q) => $q->where('activo', $f['activo']))
            ->latest('created_at')->latest('id');
    }
}
