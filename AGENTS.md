# AGENTS.md — Sistema de Matrícula CLIA

Matrícula de estudiantes de **nuevo ingreso** de Chiara Lubich Academy. Reemplaza al sistema anterior (`matricula.clia.academy/`, solo de consulta: no se modifica). La descripción funcional está en `DOCUMENTACION.md` y los requisitos en `DetallesPlantilla.txt`.

## Stack

PHP 8.4 · Laravel 12 · MySQL · Blade · Tailwind CSS 4 · Alpine.js 3 · Vite 7 · ApexCharts · spatie/laravel-permission · cmgmyr/messenger · barryvdh/laravel-dompdf · Pest

## Mapa

```
app/
├── Console/Commands/        clia:importar (datos del sistema anterior)
├── Enums/EstadoMatricula    los cinco pasos del proceso
├── Events/, Listeners/      mensajes y notificaciones automáticas
├── Helpers/MenuHelper       menú lateral, filtrado por permisos
├── Http/                    Controllers (Admin/, Estudiante/, Auth/), Middleware, Requests
├── Observers/               avanzan el paso y limpian archivos
├── Policies/UserPolicy
├── Services/                Mensajeria, Credenciales
└── Support/                 CicloEscolar, Clave, Exportar (Excel, PDF, impresión)
resources/
├── css/app.css              tema (@theme) y clases propias
├── js/                      app.js y components/graficas.js
└── views/
    ├── layouts/             base, app (con menú), acceso (inicio de sesión y contraseña)
    ├── components/app/      alertas, campo, exportar, filtros, icono, modal, paso, stat, tabla
    ├── pages/               pantallas
    └── exports/, mails/, errors/
```

## Reglas del proyecto

- Interfaz, mensajes y nombres de dominio **en español**. No hay traducciones a otros idiomas, RTL ni modo oscuro.
- Colores: celeste `#3D9DAB` y mostaza `#E0B92D` (tokens en `app.css`); fondo y menú blancos.
- Dos roles: `Administrador` y `Estudiante`, uno por usuario. Sin pantallas de roles ni permisos.
- Sin colas ni Jobs: todo se ejecuta en el momento.
- Archivos personales (pruebas, comprobantes, diagnósticos, adjuntos) en el disco privado; se descargan por `/archivos/...` comprobando dueño o administrador.
- Zona horaria `America/Panama`. "Año entrante" es el año actual + 1.
- Los matriculados no se vuelven a matricular: está fuera del alcance.
- No instalar paquetes de Composer o npm sin consultar.

## Interfaz

- Reutilizar los componentes `<x-app.*>` y las clases `.btn`, `.campo`, `.etiqueta`, `.tarjeta`, `.tabla`, `.insignia` antes de crear estilos.
- Tailwind 4 se configura en `resources/css/app.css`; no crear `tailwind.config.js`.
- Los campos de fecha usan el selector nativo del navegador.
- Confirmaciones: `data-confirmar` en el formulario (opcionales `data-titulo`, `data-boton`, `data-peligro`). No usar `window.confirm`.
- Al enviar un formulario POST la animación sale dentro del botón. La ventana "Procesando…" es solo para editar, restablecer, activar, desactivar y eliminar en Usuarios (`data-carga-popup`); no añadirla en otro sitio sin que se pida.
- Los formularios dentro de un modal, o con `data-en-linea`, se envían sin recargar y muestran los errores bajo cada campo (`resources/js/formularios.js`). Los mensajes de `lang/es/validation.php` son cortos a propósito.
- Las pantallas no llevan animación de entrada; el estado del menú se aplica antes de pintar.
- Al imprimir se ocultan menú, cabecera, `button`, `.btn` y avisos (`app.css`); no poner contenido imprimible dentro de un botón.

## Añadir una pantalla

1. Ruta en `routes/web.php`, controlador y vista en `resources/views/pages/` (`@extends('layouts.app')`, con `title`).
2. Entrada en `app/Helpers/MenuHelper.php`.
3. Si es restringida, el permiso en `database/seeders/RoleSeeder.php` y luego `php artisan db:seed --class=RoleSeeder` y `php artisan permission:cache-reset`.
4. Prueba en `tests/Feature/`.

## Verificación

```bash
php artisan test          # MySQL, base clia_matricula_test (se vacía)
npm run build
vendor/bin/pint --dirty
php artisan serve         # y en otra terminal: npm run dev
```

No ejecutar `migrate:fresh` sobre `clia_matricula` (datos importados) ni escribir en `clia_original` (datos del sistema anterior).
