<?php

use App\Models\Ajuste;
use App\Models\Anuncio;
use App\Models\ArchivoMensaje;
use App\Models\CursoVerano;
use App\Models\Evento;
use App\Models\SeccionInformativa;
use App\Notifications\AvisoSistema;
use Cmgmyr\Messenger\Models\Thread;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

test('todas las pantallas comunes cargan para ambos roles', function () {
    foreach ([admin(), estudiante()] as $u) {
        $this->actingAs($u);
        foreach (['dashboard', 'perfil', 'notificaciones.index', 'mensajes.index', 'mensajes.create', 'verano.index', 'documentos'] as $ruta) {
            $this->get(route($ruta))->assertOk();
        }
        foreach (['enviados', 'papelera'] as $carpeta) {
            $this->get(route('mensajes.index', ['carpeta' => $carpeta, 'buscar' => 'x', 'sin_leer' => 1]))->assertOk();
        }
        $this->get(route('documentos.pdf'))->assertOk();
    }
});

test('mensajeria: privacidad, respuestas, adjuntos y papelera', function () {
    $admin = admin();
    $ana = estudiante();
    $otro = estudiante();

    // Un estudiante no escribe a otro estudiante ni adjunta archivos.
    $this->actingAs($ana)->post(route('mensajes.store'), ['destinatarios' => [$otro->id], 'asunto' => 'a', 'mensaje' => 'b'])->assertSessionHasErrors('destinatarios.0');
    $this->post(route('mensajes.store'), ['destinatarios' => [$admin->id], 'asunto' => 'Duda', 'mensaje' => 'Hola <script>x</script>'])->assertSessionHasNoErrors();
    $hilo = Thread::firstOrFail();

    $this->actingAs($otro)->get(route('mensajes.show', $hilo->id))->assertNotFound();
    $this->post(route('mensajes.responder', $hilo->id), ['mensaje' => 'x'])->assertNotFound();

    $this->actingAs($admin)->get(route('mensajes.index'))->assertSee('Duda');
    $this->get(route('mensajes.show', $hilo->id))->assertOk()->assertDontSee('<script>x</script>', false);
    $this->post(route('mensajes.responder', $hilo->id), ['mensaje' => 'Respuesta', 'archivos' => [UploadedFile::fake()->create('g.pdf', 5, 'application/pdf')]])
        ->assertSessionHasNoErrors();
    $adjunto = ArchivoMensaje::firstOrFail();

    $this->actingAs($ana)->get(route('mensajes.adjunto', $adjunto))->assertOk();
    $this->actingAs($otro)->get(route('mensajes.adjunto', $adjunto))->assertNotFound();

    $this->actingAs($ana)->delete(route('mensajes.papelera', $hilo->id));
    $this->get(route('mensajes.index'))->assertDontSee('Duda');
    $this->get(route('mensajes.index', 'papelera'))->assertSee('Duda');
    $this->put(route('mensajes.restaurar', $hilo->id));
    $this->get(route('mensajes.index'))->assertSee('Duda');

    $this->delete(route('mensajes.destroy', $hilo->id));
    $this->actingAs($admin)->delete(route('mensajes.destroy', $hilo->id));
    expect(Thread::withTrashed()->count())->toBe(0);
    Storage::disk('local')->assertMissing($adjunto->ruta_documento);
});

test('notificaciones: solo las propias', function () {
    $u = estudiante();
    $u->notify(new AvisoSistema('Hola', 'Mensaje', route('dashboard')));
    $id = $u->notifications()->value('id');

    $this->actingAs(estudiante())->get(route('notificaciones.abrir', $id))->assertNotFound();
    $this->actingAs($u)->get(route('notificaciones.abrir', $id))->assertRedirect(route('dashboard'));
    expect($u->unreadNotifications()->count())->toBe(0);
});

test('anuncios, verano, informacion y logos: crear, editar y eliminar', function () {
    $this->actingAs(admin());
    $img = fn () => UploadedFile::fake()->create('a.png', 5, 'image/png'); // sin GD local

    $this->post(route('admin.anuncios.store'), ['titulo' => 'Robótica', 'imagen' => $img()])->assertSessionHasNoErrors();
    $anuncio = Anuncio::first();
    $anterior = $anuncio->ruta_anuncios;
    $this->put(route('admin.anuncios.update', $anuncio), ['titulo' => 'Robótica 2', 'imagen' => $img()]);
    Storage::disk('public')->assertMissing($anterior);
    $this->get(route('dashboard'))->assertSee('Robótica 2');
    $this->delete(route('admin.anuncios.destroy', $anuncio));
    expect(Anuncio::count())->toBe(0);

    $this->post(route('admin.verano.store'), ['nombre_grado' => 'Kinder', 'archivo' => $img()])->assertSessionHasNoErrors();
    $curso = CursoVerano::first();
    $this->put(route('admin.verano.update', $curso), ['nombre_grado' => 'Prekinder'])->assertSessionHasNoErrors();
    $this->get(route('verano.index'))->assertSee('Prekinder');
    $this->delete(route('admin.verano.destroy', $curso));
    Storage::disk('public')->assertMissing($curso->ruta_curso);

    $banco = SeccionInformativa::where('clave', 'informacion_bancaria')->first();
    $this->get(route('admin.informacion.edit'))->assertOk();
    $this->put(route('admin.informacion.update'), ['secciones' => [$banco->id => ['titulo' => 'Banco', 'contenido' => 'Cuenta 999']], 'costos' => [1 => 400]])
        ->assertSessionHasNoErrors();
    $this->get(route('documentos'))->assertSee('Cuenta 999')->assertSee('B/. 400.00');

    $this->get(route('admin.logos.edit'))->assertOk();
    $this->put(route('admin.logos.update', 'logo_principal'), ['imagen' => UploadedFile::fake()->create('x.svg', 5, 'image/svg+xml')])->assertSessionHasErrors('imagen');
    $this->put(route('admin.logos.update', 'logo_principal'), ['imagen' => $img()])->assertSessionHasNoErrors();
    expect(Ajuste::logo('logo_principal'))->toContain('logos/');
    $this->delete(route('admin.logos.destroy', 'logo_principal'));
    expect(Ajuste::logo('logo_principal'))->toContain('clia_logo.png');
});

test('el perfil exige la contraseña actual y el estudiante no cambia su nombre', function () {
    $u = estudiante(['name' => 'Real']);
    $this->actingAs($u)->patch(route('perfil.update'), ['email' => 'nuevo@clia.test', 'telefono' => '1'])->assertSessionHasErrors('current_password');
    $this->patch(route('perfil.update'), ['email' => 'nuevo@clia.test', 'telefono' => '1', 'current_password' => 'password', 'name' => 'Falso'])->assertSessionHasNoErrors();
    expect($u->fresh()->name)->toBe('Real')->and($u->fresh()->email)->toBe('nuevo@clia.test');
});

test('calendario: solo el administrador lo ve y gestiona los eventos', function () {
    $datos = ['titulo' => 'Reunion de padres', 'fecha' => now()->toDateString(), 'hora' => '08:30'];
    $this->actingAs(admin())->post(route('admin.eventos.store'), $datos)->assertSessionHasNoErrors();
    $evento = Evento::firstOrFail();
    $this->put(route('admin.eventos.update', $evento), ['titulo' => 'Acto civico'] + $datos)->assertSessionHasNoErrors();

    $this->get(route('calendar'))->assertOk()->assertSee('Acto civico');
    $this->actingAs(estudiante())->get(route('calendar'))->assertForbidden();
    $this->get(route('dashboard'))->assertOk()->assertDontSee(route('calendar'));
    $this->get(route('verano.index'))->assertOk()->assertDontSee('v_buscar');
    $this->post(route('admin.eventos.store'), $datos)->assertForbidden();
    $this->delete(route('admin.eventos.destroy', $evento))->assertForbidden();

    $this->actingAs(admin())->delete(route('admin.eventos.destroy', $evento));
    expect(Evento::count())->toBe(0);
});
