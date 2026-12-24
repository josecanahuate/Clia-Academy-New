<?php

use App\Mail\CredencialesAcceso;
use App\Models\User;
use Cmgmyr\Messenger\Models\Thread;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

function datosUsuario(array $extra = []): array
{
    return $extra + [
        'name' => 'María José', 'apellido' => 'Núñez Pérez', 'telefono' => '6000-1111', 'email' => 'mama@clia.test',
        'grado_id' => 2, 'anio_matricula' => now()->year + 1, 'rol' => 'Estudiante',
    ];
}

test('crea un estudiante con clave temporal, correo, rol unico y bienvenida', function () {
    $this->actingAs(admin())->post(route('admin.usuarios.store'), datosUsuario())->assertSessionHasNoErrors()->assertSessionHas('success');

    $u = User::where('email', 'mama@clia.test')->firstOrFail();
    expect(Hash::check('marianunezlubich$'.now()->year, $u->password))->toBeTrue()
        ->and($u->must_change_password)->toBeTrue()
        ->and($u->getRoleNames()->all())->toBe(['Estudiante'])
        ->and($u->notifications()->count())->toBe(1)
        ->and(Thread::forUser($u->id)->count())->toBe(1);
    Mail::assertSent(CredencialesAcceso::class, fn ($m) => $m->hasTo($u->email));
});

test('el correo de credenciales se renderiza', function () {
    $html = (new CredencialesAcceso(estudiante(), 'clave-temporal'))->render();
    expect($html)->toContain('clave-temporal')->toContain('Acceder');
});

test('valida los datos al crear', function () {
    estudiante(['email' => 'mama@clia.test']);
    $this->actingAs(admin())->post(route('admin.usuarios.store'), datosUsuario(['name' => '<script>', 'rol' => 'Root']))
        ->assertSessionHasErrors(['name', 'email', 'rol']);
});

test('lista, filtra, edita y exporta', function () {
    $yo = admin();
    $u = estudiante(['name' => 'Zacarías', 'apellido' => 'Quintero']);
    estudiante(['name' => 'Otra', 'apellido' => 'Persona', 'anio_matricula' => 2024]);

    $this->actingAs($yo)->get(route('admin.usuarios.index'))->assertOk()->assertSee('Zacarías Quintero')->assertSee('Otra Persona');
    $this->get(route('admin.usuarios.index', ['buscar' => 'zaca quint']))->assertSee('Zacarías')->assertDontSee('Otra Persona');
    $this->get(route('admin.usuarios.index', ['anio' => 2024]))->assertSee('Otra Persona')->assertDontSee('Zacarías');
    $this->get(route('admin.usuarios.index', ['buscar' => '%']))->assertOk()->assertDontSee('Zacarías');

    $this->put(route('admin.usuarios.update', $u), datosUsuario(['email' => $u->email, 'grado_id' => 5]))->assertSessionHasNoErrors();
    expect($u->fresh()->grado_id)->toBe(5);

    $this->get(route('admin.usuarios.exportar', 'excel'))->assertOk()->assertDownload();
    $this->get(route('admin.usuarios.exportar', 'pdf'))->assertOk()->assertHeader('content-type', 'application/pdf');
    $this->get(route('admin.usuarios.exportar', 'imprimir'))->assertOk()->assertSee('window.print', false);
});

test('el administrador no cambia su propio rol ni se desactiva', function () {
    $yo = admin();
    $this->actingAs($yo)->put(route('admin.usuarios.update', $yo), datosUsuario(['email' => $yo->email]))->assertForbidden();
    $this->patch(route('admin.usuarios.estado', $yo))->assertForbidden();
    $this->delete(route('admin.usuarios.destroy', $yo))->assertForbidden();
    expect($yo->fresh()->getRoleNames()->all())->toBe(['Administrador']);
});

test('restablece la contraseña y obliga a cambiarla', function () {
    $u = estudiante(['name' => 'Ana', 'apellido' => 'Gómez']);
    $this->actingAs(admin())->patch(route('admin.usuarios.restablecer', $u))->assertSessionHas('success');
    expect(Hash::check('anagomezlubich$'.now()->year, $u->fresh()->password))->toBeTrue()
        ->and($u->fresh()->must_change_password)->toBeTrue();
});

test('desactiva y elimina con sus conversaciones y notificaciones', function () {
    $yo = admin();
    $this->actingAs($yo)->post(route('admin.usuarios.store'), datosUsuario());
    $u = User::where('email', 'mama@clia.test')->first();

    $this->patch(route('admin.usuarios.estado', $u));
    expect($u->fresh()->activo)->toBeFalse();

    $this->delete(route('admin.usuarios.destroy', $u))->assertSessionHas('success');
    expect(User::find($u->id))->toBeNull()
        ->and(Thread::withTrashed()->count())->toBe(0)
        ->and(DB::table('notifications')->where('notifiable_id', $u->id)->count())->toBe(0);
});

test('no se cambia el rol de un estudiante aunque se fuerce la peticion', function () {
    $u = estudiante();

    $this->actingAs(admin())->put(route('admin.usuarios.update', $u), datosUsuario(['email' => $u->email, 'rol' => 'Administrador']))->assertForbidden();

    expect($u->fresh()->hasRole('Estudiante'))->toBeTrue()->and($u->fresh()->esAdministrador())->toBeFalse();
});
