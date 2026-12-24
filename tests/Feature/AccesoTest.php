<?php

use App\Models\User;
use Database\Seeders\UsuarioSeeder;
use Illuminate\Support\Facades\Hash;

test('la pagina principal es el inicio de sesion, sin Recordarme', function () {
    $this->get('/')->assertOk()->assertSee('Iniciar Sesión')->assertDontSee('Recordarme');
});

test('un invitado es enviado al inicio de sesion', function () {
    $this->get('/dashboard')->assertRedirect('/');
    $this->get('/admin/usuarios')->assertRedirect('/');
});

test('rechaza credenciales incorrectas, intentos de inyeccion y usuarios inactivos', function () {
    estudiante(['email' => 'a@clia.test']);
    estudiante(['email' => 'b@clia.test', 'activo' => false]);

    $this->post('/login', ['email' => 'a@clia.test', 'password' => 'mala'])->assertSessionHasErrors('email');
    $this->post('/login', ['email' => "a@clia.test' OR '1'='1", 'password' => "' OR 1=1 --"])->assertSessionHasErrors('email');
    $this->post('/login', ['email' => ['a@clia.test'], 'password' => ['x']])->assertSessionHasErrors('email');
    $this->post('/login', ['email' => 'b@clia.test', 'password' => 'password'])->assertSessionHasErrors('email');
    $this->assertGuest();
});

test('bloquea tras cinco intentos fallidos', function () {
    estudiante(['email' => 'a@clia.test']);
    foreach (range(1, 5) as $i) {
        $this->post('/login', ['email' => 'a@clia.test', 'password' => 'mala']);
    }
    $this->post('/login', ['email' => 'a@clia.test', 'password' => 'password'])->assertSessionHasErrors('email');
    $this->assertGuest();
});

test('inicia y cierra sesion', function () {
    $u = estudiante(['email' => 'a@clia.test']);
    $this->post('/login', ['email' => 'A@clia.test', 'password' => 'password'])->assertRedirect('/dashboard');
    $this->assertAuthenticatedAs($u);
    $this->post('/logout')->assertRedirect('/');
    $this->assertGuest();
});

test('en el primer ingreso obliga a cambiar la contraseña', function () {
    $u = estudiante(['must_change_password' => true]);

    $this->actingAs($u)->get('/dashboard')->assertRedirect(route('password.cambiar'));
    $this->get(route('password.cambiar'))->assertOk();
    $this->put(route('password.actualizar'), ['current_password' => 'password', 'password' => 'corta', 'password_confirmation' => 'corta'])
        ->assertSessionHasErrors('password');
    $this->put(route('password.actualizar'), ['current_password' => 'password', 'password' => 'NuevaClave2026', 'password_confirmation' => 'NuevaClave2026'])
        ->assertRedirect(route('dashboard'));

    expect($u->fresh()->must_change_password)->toBeFalse()
        ->and(Hash::check('NuevaClave2026', $u->fresh()->password))->toBeTrue();
});

test('un usuario desactivado con sesion abierta es expulsado', function () {
    $this->actingAs(estudiante(['activo' => false]))->get('/dashboard')->assertRedirect(route('login'));
    $this->assertGuest();
});

test('un estudiante no puede entrar a ninguna pantalla de administracion', function (string $url) {
    $this->actingAs(estudiante())->get($url)->assertForbidden();
})->with([
    '/admin/usuarios', '/admin/usuarios/exportar/excel', '/admin/pruebas', '/admin/contratos', '/admin/formularios',
    '/admin/matriculados', '/admin/estados', '/admin/comprobantes', '/admin/informacion', '/admin/logos',
]);

test('UsuarioSeeder crea un administrador y un estudiante sin cambio obligatorio y sin duplicarlos', function () {
    $this->seed(UsuarioSeeder::class);
    $this->seed(UsuarioSeeder::class);

    expect(User::count())->toBe(2)->and(User::where('must_change_password', true)->count())->toBe(0)
        ->and(User::firstWhere('email', 'admin@clia.academy')->esAdministrador())->toBeTrue()
        ->and(User::firstWhere('email', 'estudiante@clia.academy')->esAdministrador())->toBeFalse();

    $this->post('/login', ['email' => 'estudiante@clia.academy', 'password' => 'Clia.Estudiante2026'])->assertRedirect('/dashboard');
    $this->get('/dashboard')->assertOk();
    $this->post('/logout');
    $this->post('/login', ['email' => 'admin@clia.academy', 'password' => 'Clia.Admin2026'])->assertRedirect('/dashboard');
    $this->get('/admin/usuarios')->assertOk();
});

test('el cambio obligatorio bloquea todo el sistema y rechaza datos incorrectos', function () {
    $u = estudiante(['must_change_password' => true]);
    $this->post('/login', ['email' => $u->email, 'password' => 'password'])->assertRedirect('/dashboard');

    foreach (['dashboard', 'perfil', 'mensajes.index', 'estudiante.prueba', 'documentos'] as $ruta) {
        $this->get(route($ruta))->assertRedirect(route('password.cambiar'));
    }

    $cambiar = fn (array $datos) => $this->put(route('password.actualizar'), $datos);
    $cambiar(['current_password' => 'mala', 'password' => 'nueva123', 'password_confirmation' => 'nueva123'])->assertSessionHasErrors('current_password');
    $cambiar(['current_password' => 'password', 'password' => 'nueva123', 'password_confirmation' => 'otra123'])->assertSessionHasErrors('password');
    $cambiar(['current_password' => 'password', 'password' => 'password', 'password_confirmation' => 'password'])->assertSessionHasErrors('password');
    $cambiar(['current_password' => 'password', 'password' => 'sencilla', 'password_confirmation' => 'sencilla'])->assertSessionHasNoErrors();

    $this->get(route('dashboard'))->assertOk();
});
