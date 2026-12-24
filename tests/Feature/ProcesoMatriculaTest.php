<?php

use App\Enums\EstadoMatricula;
use App\Models\FormularioMatricula;
use Cmgmyr\Messenger\Models\Thread;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

function datosFormulario(array $extra = []): array
{
    return $extra + [
        'nombre_estudiante' => 'Niño de Prueba', 'edad_estudiante' => 6, 'fecha_nacimiento' => '2020-05-10', 'nacionalidad_estudiante' => 'Panameña',
        'residencia_estudiante' => 'La Chorrera', 'nombre_madre' => 'Mamá Prueba', 'celular_madre' => '6000-2222', 'email_madre' => 'madre@clia.test',
        'firma' => 'Mamá Prueba', 'grado_nuevo' => 'PRIMER GRADO', 'grado_anterior' => 'KINDER', 'condicion_especial' => 0, 'adecuacion_especial' => 0,
        'responsable_retiro' => 'Abuela', 'cedula_responsable_retiro' => '8-1-1', 'celular_responsable_retiro' => '6000-3333',
        'emergencia_uno' => 'Tía 8-2-2', 'celular_emergencia_uno' => '6000-4444', 'emergencia_dos' => 'Tío 8-3-3', 'celular_emergencia_dos' => '6000-5555',
        'tratamiento' => 1, 'uso_fotos' => 0, 'comprobante_pago' => UploadedFile::fake()->create('pago.pdf', 100, 'application/pdf'),
    ];
}

test('flujo completo: prueba, contrato, formulario, devolucion, aprobacion', function () {
    $admin = admin();
    $alumno = estudiante();
    $paso = fn () => $alumno->fresh()->paso();

    // Aún no puede llenar el formulario.
    $this->actingAs($alumno)->get(route('estudiante.formulario'))->assertOk()->assertSee('aún no está habilitado');
    $this->post(route('estudiante.formulario.store'), datosFormulario())->assertForbidden();

    $this->actingAs($admin)->get(route('admin.pruebas.index'))->assertOk()->assertSee($alumno->apellido);
    $this->post(route('admin.pruebas.store', $alumno), ['prueba' => UploadedFile::fake()->create('p.exe', 10)])->assertSessionHasErrors('prueba');
    $this->post(route('admin.pruebas.store', $alumno), ['prueba' => UploadedFile::fake()->create('p.pdf', 10, 'application/pdf'), 'comentario' => 'Muy bien'])
        ->assertSessionHasNoErrors();
    expect($paso())->toBe(EstadoMatricula::PruebaDisponible);

    $prueba = $alumno->fresh()->prueba;
    $this->actingAs($alumno)->get(route('estudiante.prueba'))->assertOk()->assertSee('Muy bien');
    $this->get(route('archivos.prueba', $prueba))->assertOk();
    $this->actingAs(estudiante())->get(route('archivos.prueba', $prueba))->assertForbidden();

    $this->actingAs($admin)->get(route('admin.contratos.index'))->assertOk()->assertSee($alumno->apellido);
    $this->patch(route('admin.contratos.habilitar', $alumno))->assertSessionHas('success');
    expect($paso())->toBe(EstadoMatricula::FormularioHabilitado);

    $this->actingAs($alumno->fresh())->get(route('estudiante.formulario.create'))->assertOk()->assertSee('Contactos de emergencia');
    $this->post(route('estudiante.formulario.store'), datosFormulario(['comprobante_pago' => null]))->assertSessionHasErrors('comprobante_pago');
    $this->post(route('estudiante.formulario.store'), datosFormulario(['aprobado' => 1, 'user_id' => $admin->id]))->assertSessionHasNoErrors();

    $formulario = FormularioMatricula::firstOrFail();
    expect($paso())->toBe(EstadoMatricula::FormularioEnviado)
        ->and($formulario->user_id)->toBe($alumno->id)
        ->and($formulario->aprobado)->toBeFalse()
        ->and($admin->notifications()->count())->toBe(1);
    Storage::disk('local')->assertExists($formulario->documentos->first()->ruta_documento);
    $this->actingAs($alumno->fresh())->get(route('estudiante.formulario'))->assertSee('en revisión');

    $this->actingAs($admin)->get(route('admin.formularios.index'))->assertOk()->assertSee($alumno->apellido);
    $this->get(route('admin.formularios.show', $formulario))->assertOk()->assertSee('Mamá Prueba')->assertSee('Aprobar matrícula');
    $this->patch(route('admin.formularios.devolver', $formulario), ['observacion' => 'Falta la cédula'])->assertSessionHas('success');
    expect($paso())->toBe(EstadoMatricula::FormularioHabilitado);

    // Reenvío sin volver a subir el comprobante: se actualiza el mismo formulario.
    $this->actingAs($alumno->fresh())->get(route('estudiante.formulario.create'))->assertSee('Falta la cédula');
    $this->post(route('estudiante.formulario.store'), datosFormulario(['cedula_estudiante' => '8-9-9', 'comprobante_pago' => null]))->assertSessionHasNoErrors();
    expect(FormularioMatricula::count())->toBe(1)->and($paso())->toBe(EstadoMatricula::FormularioEnviado);

    $this->actingAs($admin)->patch(route('admin.formularios.aprobar', $formulario))->assertSessionHas('success');
    expect($paso())->toBe(EstadoMatricula::Matriculado)->and($alumno->fresh()->grado_id)->toBe(3);
    $this->patch(route('admin.formularios.aprobar', $formulario))->assertStatus(422);

    $this->get(route('admin.matriculados.index'))->assertOk()->assertSee($alumno->apellido);
    $this->get(route('admin.formularios.pdf', $formulario))->assertOk()->assertHeader('content-type', 'application/pdf');
    $this->get(route('admin.matriculados.exportar', 'excel'))->assertDownload();
    $this->get(route('admin.comprobantes.index'))->assertOk()->assertSee($alumno->apellido)->assertSee('B/. 390.00');
    $this->get(route('admin.comprobantes.exportar', 'pdf'))->assertOk();
    $this->get(route('admin.comprobantes.index', ['anio' => 2020]))->assertViewHas('comprobantes', fn ($c) => $c->total() === 0);

    // bienvenida no aplica (factory); prueba, formulario habilitado, devolución y matrícula
    expect(Thread::forUser($alumno->id)->count())->toBe(4);

    // Eliminar borra sus archivos.
    $rutas = [$formulario->documentos()->first()->ruta_documento, $prueba->ruta_prueba];
    $this->delete(route('admin.usuarios.destroy', $alumno));
    foreach ($rutas as $ruta) {
        Storage::disk('local')->assertMissing($ruta);
    }
    expect(FormularioMatricula::count())->toBe(0);
});

test('hermanos pueden registrar los mismos padres', function () {
    foreach ([1, 2] as $i) {
        $u = estudiante(['estado_id' => 3]);
        $this->actingAs($u)->post(route('estudiante.formulario.store'), datosFormulario(['cedula_madre' => '8-100-100']))->assertSessionHasNoErrors();
    }
    expect(FormularioMatricula::count())->toBe(2);
});

test('estados y panel cuentan solo estudiantes activos y respetan filtros', function () {
    estudiante();
    estudiante(['estado_id' => 5, 'grado_id' => 3]);
    estudiante(['estado_id' => 5, 'activo' => false]);
    estudiante(['estado_id' => 5, 'anio_matricula' => 2024]);
    $this->actingAs(admin());

    $this->get(route('admin.estados.index'))->assertOk()->assertViewHas('conteos', fn ($c) => $c[1] === 1 && $c[5] === 2);
    $this->get(route('admin.estados.index', ['grado' => 3]))->assertViewHas('conteos', fn ($c) => $c->sum() === 1);
    $this->get(route('admin.estados.exportar', 'excel'))->assertDownload();
    $this->get(route('dashboard'))->assertOk()->assertViewHas('total', 2);
    $this->get(route('dashboard', ['anio' => 'todos']))->assertViewHas('total', 3);
    $this->get(route('dashboard', ['anio' => 2024, 'desde' => now()->subDay()->toDateString()]))->assertViewHas('total', 1);
});
