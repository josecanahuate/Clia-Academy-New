<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\ArchivoController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\CalendarioController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Estudiante;
use App\Http\Controllers\InformacionController;
use App\Http\Controllers\MensajeController;
use App\Http\Controllers\NotificacionController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\VeranoController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->middleware('throttle:10,1')->name('login.store');
});

Route::middleware(['auth', 'activo'])->group(function () {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
    Route::get('/cambiar-contrasena', [PasswordController::class, 'edit'])->name('password.cambiar');
    Route::put('/cambiar-contrasena', [PasswordController::class, 'update'])->middleware('throttle:6,1')->name('password.actualizar');

    Route::middleware('password.changed')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/calendario', [CalendarioController::class, 'index'])->middleware('can:admin.calendario.gestionar')->name('calendar');
        Route::get('/perfil', [PerfilController::class, 'edit'])->name('perfil');
        Route::patch('/perfil', [PerfilController::class, 'update'])->middleware('throttle:6,1')->name('perfil.update');

        Route::controller(NotificacionController::class)->prefix('notificaciones')->name('notificaciones.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/{id}', 'abrir')->whereUuid('id')->name('abrir');
            Route::post('/leer-todas', 'leerTodas')->name('leer-todas');
            Route::delete('/{id}', 'destroy')->whereUuid('id')->name('destroy');
        });

        Route::controller(MensajeController::class)->prefix('mensajes')->name('mensajes.')->group(function () {
            Route::get('/redactar', 'create')->name('create');
            Route::post('/', 'store')->middleware('throttle:20,1')->name('store');
            Route::get('/adjunto/{archivo}', 'adjunto')->name('adjunto');
            Route::get('/{carpeta?}', 'index')->whereIn('carpeta', ['recibidos', 'enviados', 'papelera'])->name('index');
            Route::get('/{hilo}', 'show')->whereNumber('hilo')->name('show');
            Route::post('/{hilo}', 'responder')->whereNumber('hilo')->middleware('throttle:20,1')->name('responder');
            Route::delete('/{hilo}', 'papelera')->whereNumber('hilo')->name('papelera');
            Route::put('/{hilo}/restaurar', 'restaurar')->whereNumber('hilo')->name('restaurar');
            Route::delete('/{hilo}/definitivo', 'destroy')->whereNumber('hilo')->name('destroy');
        });

        Route::get('/curso-verano', [VeranoController::class, 'index'])->name('verano.index');
        Route::get('/documentos-requeridos', [InformacionController::class, 'documentos'])->name('documentos');
        Route::get('/documentos-requeridos/pdf', [InformacionController::class, 'pdf'])->name('documentos.pdf');
        Route::get('/archivos/prueba/{prueba}', [ArchivoController::class, 'prueba'])->name('archivos.prueba');
        Route::get('/archivos/documento/{documento}', [ArchivoController::class, 'documento'])->name('archivos.documento');

        Route::middleware('role:Estudiante')->prefix('mi-matricula')->name('estudiante.')->group(function () {
            Route::get('/prueba', [Estudiante\PruebaController::class, 'index'])->middleware('can:users.prueba.index')->name('prueba');
            Route::middleware('can:users.formulario.index')->controller(Estudiante\FormularioController::class)->group(function () {
                Route::get('/formulario', 'index')->name('formulario');
                Route::get('/formulario/completar', 'create')->name('formulario.create');
                Route::post('/formulario', 'store')->name('formulario.store');
            });
        });

        Route::middleware('role:Administrador')->prefix('admin')->name('admin.')->group(function () {
            Route::middleware('can:admin.users.index')->controller(Admin\UsuarioController::class)->prefix('usuarios')->name('usuarios.')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/exportar/{formato}', 'exportar')->name('exportar');
                Route::post('/', 'store')->middleware('can:admin.users.store')->name('store');
                Route::put('/{usuario}', 'update')->middleware('can:admin.users.update')->name('update');
                Route::patch('/{usuario}/estado', 'estado')->name('estado');
                Route::patch('/{usuario}/restablecer', 'restablecer')->middleware('can:admin.users.update')->name('restablecer');
                Route::delete('/{usuario}', 'destroy')->name('destroy');
            });

            Route::middleware('can:admin.pruebas.index')->group(function () {
                Route::get('/pruebas', [Admin\PruebaController::class, 'index'])->name('pruebas.index');
                Route::post('/pruebas/{usuario}', [Admin\PruebaController::class, 'store'])->name('pruebas.store');
            });

            Route::middleware('can:admin.pruebas.aprobacion')->group(function () {
                Route::get('/contratos', [Admin\ContratoController::class, 'index'])->name('contratos.index');
                Route::patch('/contratos/{usuario}', [Admin\ContratoController::class, 'habilitar'])->name('contratos.habilitar');
            });

            Route::middleware('can:admin.formularios.index')->controller(Admin\FormularioController::class)->prefix('formularios')->name('formularios.')->group(function () {
                Route::get('/', 'index')->name('index');
                Route::get('/{formulario}', 'show')->name('show');
                Route::get('/{formulario}/pdf', 'pdf')->name('pdf');
                Route::patch('/{formulario}/aprobar', 'aprobar')->name('aprobar');
                Route::patch('/{formulario}/devolver', 'devolver')->name('devolver');
            });

            Route::middleware('can:admin.matriculados.index')->group(function () {
                Route::get('/matriculados', [Admin\MatriculadoController::class, 'index'])->name('matriculados.index');
                Route::get('/matriculados/exportar/{formato}', [Admin\MatriculadoController::class, 'exportar'])->name('matriculados.exportar');
            });

            Route::middleware('can:admin.estados.index')->group(function () {
                Route::get('/estados', [Admin\EstadoController::class, 'index'])->name('estados.index');
                Route::get('/estados/exportar/{formato}', [Admin\EstadoController::class, 'exportar'])->name('estados.exportar');
            });

            Route::middleware('can:admin.comprobantes.index')->group(function () {
                Route::get('/comprobantes', [Admin\ComprobanteController::class, 'index'])->name('comprobantes.index');
                Route::get('/comprobantes/exportar/{formato}', [Admin\ComprobanteController::class, 'exportar'])->name('comprobantes.exportar');
            });

            Route::middleware('can:admin.calendario.gestionar')->controller(CalendarioController::class)->prefix('eventos')->name('eventos.')->group(function () {
                Route::post('/', 'store')->name('store');
                Route::put('/{evento}', 'update')->name('update');
                Route::delete('/{evento}', 'destroy')->name('destroy');
            });

            Route::middleware('can:admin.anuncios.edit')->controller(Admin\AnuncioController::class)->prefix('anuncios')->name('anuncios.')->group(function () {
                Route::post('/', 'store')->name('store');
                Route::put('/{anuncio}', 'update')->name('update');
                Route::delete('/{anuncio}', 'destroy')->name('destroy');
            });

            Route::middleware('can:admin.verano.gestionar')->controller(VeranoController::class)->prefix('verano')->name('verano.')->group(function () {
                Route::post('/', 'store')->name('store');
                Route::put('/{curso}', 'update')->name('update');
                Route::delete('/{curso}', 'destroy')->name('destroy');
            });

            Route::middleware('can:admin.informacion.editar')->group(function () {
                Route::get('/informacion', [Admin\ContenidoController::class, 'edit'])->name('informacion.edit');
                Route::put('/informacion', [Admin\ContenidoController::class, 'update'])->name('informacion.update');
            });

            Route::middleware('can:admin.logos.editar')->group(function () {
                Route::get('/logos', [Admin\LogoController::class, 'edit'])->name('logos.edit');
                Route::put('/logos/{clave}', [Admin\LogoController::class, 'update'])->name('logos.update');
                Route::delete('/logos/{clave}', [Admin\LogoController::class, 'destroy'])->name('logos.destroy');
            });
        });
    });
});
