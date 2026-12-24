# Sistema de Matrícula CLIA — Documentación

Sistema para matricular estudiantes **de nuevo ingreso** en Chiara Lubich Academy (Panamá). Reemplaza a un sistema anterior (Laravel 10 + AdminLTE) con **Laravel 12** sobre la plantilla TailAdmin, ya limpiada.

**Última actualización:** 24 de diciembre de 2026.

> **Si eres un asistente que retoma este proyecto:** este archivo está pensado para que no tengas que leer todo el código. Empieza por [Cómo retomar](#0-cómo-retomar-el-proyecto) y [Pendientes](#15-pendientes). Abre solo los archivos que vayas a modificar.

## Índice

0. [Cómo retomar el proyecto](#0-cómo-retomar-el-proyecto)
1. [Tecnología y entorno](#1-tecnología-y-entorno)
2. [Instalación y cuentas](#2-instalación-y-cuentas)
3. [Importar los datos del sistema anterior](#3-importar-los-datos-del-sistema-anterior)
4. [Puesta en producción](#4-puesta-en-producción)
5. [Roles y permisos](#5-roles-y-permisos)
6. [El proceso de matrícula](#6-el-proceso-de-matrícula)
7. [Módulos](#7-módulos)
8. [Comportamiento común de la interfaz](#8-comportamiento-común-de-la-interfaz)
9. [Seguridad](#9-seguridad)
10. [Base de datos](#10-base-de-datos)
11. [Estructura del código](#11-estructura-del-código)
12. [Rutas](#12-rutas)
13. [Pruebas y verificación](#13-pruebas-y-verificación)
14. [Historial de cambios y decisiones](#14-historial-de-cambios-y-decisiones)
15. [Pendientes](#15-pendientes)

---

## 0. Cómo retomar el proyecto

### Carpetas

```
MigracionClia/                        ← carpeta de trabajo que se abre en el editor
├── matricula.clia.academy/           ← sistema VIEJO. Solo lectura: NO modificar.
│   └── matricula.clia.academy/       (el código está un nivel más adentro)
└── clia-laravel-main/                ← sistema NUEVO. Aquí se trabaja.
    ├── DOCUMENTACION.md              este archivo
    ├── DetallesPlantilla.txt         requisitos originales del usuario (14 módulos)
    └── AGENTS.md                     convenciones para modificar el código
```

### Forma de trabajar que pide el usuario

- Todo en **español**: conversación, interfaz y documentación.
- Envía los cambios en listas. Se implementa **exactamente lo pedido**, completo y sin dañar lo que funciona. Si algo adicional parece conveniente, se propone, no se añade. (Ya se quejó de un "Procesando…" que se puso donde no lo pidió.)
- Los cambios deben **verificarse** antes de darlos por hechos: pruebas automáticas y navegador.
- Ante una duda que cambie el resultado, preguntar.
- El usuario prueba después manualmente en su navegador.

### Entorno local del usuario

- Windows 11, XAMPP (MySQL), PHP 8.4, Node 22.
- Suele tener corriendo `php artisan serve` (puerto 8000) y `npm run dev` (puerto 5173). **No detenerlos.**
- Mientras `npm run dev` corre existe `public/hot` y las páginas cargan los assets de Vite. Para probar el resultado de `npm run build`, mover temporalmente `public/hot` y **restaurarlo** al terminar.

### Bases de datos (MySQL, usuario `root`)

| Base | Uso | Cuidado |
|---|---|---|
| `clia_matricula` | La de la aplicación (`.env`). Tiene los datos importados. | No ejecutar `migrate:fresh` sin permiso. |
| `clia_matricula_test` | Pruebas automáticas y de navegador. | Se vacía en cada ejecución. |
| `clia_original` | Datos del sistema anterior. | Solo leer. |
| `clia-matricula` | Base de desarrollo antigua. | No se usa. |

## 1. Tecnología y entorno

| Componente | Uso |
|---|---|
| PHP 8.4, Laravel 12 | Aplicación |
| MySQL | Base de datos (no hay `pdo_sqlite` ni extensión GD en el PHP local) |
| Blade, Tailwind CSS 4, Alpine.js 3, Vite 7 | Interfaz |
| ApexCharts 7 | Gráficas del panel |
| spatie/laravel-permission 6.21 | Roles y permisos |
| cmgmyr/messenger 2.32 | Mensajería interna (el mismo paquete del sistema anterior) |
| barryvdh/laravel-dompdf | PDF |
| Pest | Pruebas automáticas |

- La exportación a Excel se genera con código propio (`app/Support/Exportar.php`), sin librería.
- **Colores:** celeste `#3D9DAB` (token `brand`) y mostaza `#E0B92D` (token `acento`). Fondos y menú lateral blancos. Sin modo oscuro ni otros idiomas.
- **Zona horaria:** `America/Panama`. **Año entrante** = año actual + 1.
- **Sin colas, Jobs ni tareas programadas:** todo (incluido el correo) se ejecuta en el momento.

## 2. Instalación y cuentas

```bash
composer install
npm install && npm run build
cp .env.example .env        # solo si no existe .env
php artisan key:generate    # solo en una instalación nueva
# ajustar DB_DATABASE, DB_USERNAME y DB_PASSWORD en .env (en .env.example vienen comentados)
php artisan migrate
php artisan storage:link
php artisan db:seed         # catálogos, cuentas de prueba @clia.test y anuncios
php artisan serve
```

En local, `MAIL_MAILER=log` **no envía** correos: los escribe en `storage/logs/laravel.log`.

### Seeders

| Seeder | Qué crea |
|---|---|
| `CatalogosSeeder` | Obligatorio en todo entorno: estados, grados, roles y permisos, textos informativos. |
| `UsuarioSeeder` | `admin@clia.academy` y `estudiante@clia.academy`, sin cambio de contraseña obligatorio. No modifica cuentas existentes. |
| `UsersTableSeeder` | Cuentas de prueba `@clia.test`. No corre en producción. |
| `DatabaseSeeder` | Catálogos + `UsersTableSeeder` + anuncios. |

`php artisan db:seed --class=UsuarioSeeder`

| Correo | Contraseña por defecto | Rol |
|---|---|---|
| `admin@clia.academy` | `Clia.Admin2026` | Administrador |
| `estudiante@clia.academy` | `Clia.Estudiante2026` | Estudiante (paso 1, primer grado) |

- En la base local `clia_matricula`, `admin@clia.academy` **ya existía con una contraseña propia del usuario** (no es la de por defecto). No cambiarla sin permiso.
- El administrador se configura con `ADMIN_EMAIL` y `ADMIN_PASSWORD`. En producción solo se crea el administrador y la contraseña es obligatoria.
- En `clia_matricula` hay además cuentas importadas del sistema anterior, con sus contraseñas antiguas.

Cuentas de `UsersTableSeeder` (contraseña `Clia.Pruebas2026`): `admin@clia.test` (administrador), `ana@clia.test` (paso 1), `luis@clia.test` (paso 3, formulario habilitado).

## 3. Importar los datos del sistema anterior

Sobre una base **nueva y vacía** (no ejecutar `db:seed` antes: el comando se detiene si hay usuarios).

```bash
php artisan migrate:fresh      # BORRA todo lo que haya en la base de destino
php artisan clia:importar --origen=NOMBRE_BD_ANTERIOR --archivos=/ruta/sistema-anterior/storage/app
```

| Opción | Efecto |
|---|---|
| `--origen` | Base anterior en el mismo servidor MySQL (por defecto `clia_original`). Solo se lee. |
| `--archivos` | Carpeta `storage/app` del sistema anterior. |
| `--forzar-cambio` | Obliga a los estudiantes a crear una contraseña nueva. |

- **Importa:** usuarios (con rol y contraseña), formularios, documentos, pruebas, anuncios, curso de verano, conversaciones, mensajes y sus archivos.
- **Transforma:** fechas de nacimiento de texto libre a fecha (las ilegibles quedan vacías y se avisa); año de matrícula desde el formulario o año de registro + 1; archivos privados a la carpeta privada; omite mensajes de usuarios inexistentes.
- **No importa:** adjuntos de mensajería (la tabla estaba vacía), notificaciones ni roles/permisos antiguos.
- **Resultado local:** 68 usuarios, 44 formularios, 51 documentos, 62 pruebas, 2 anuncios, 3 informativos, 230 conversaciones, 225 mensajes (1 mensaje huérfano omitido, 1 fecha vacía).

## 4. Puesta en producción

1. `.env`: `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL` con `https`, `SESSION_SECURE_COOKIE=true`, base de datos y SMTP (SSL, puerto 465; ver `.env.example`), `ADMIN_PASSWORD`.
2. `composer install --no-dev --optimize-autoloader` y `npm run build`.
3. Sin datos previos: `php artisan migrate --force`, `php artisan db:seed --class=CatalogosSeeder --force` y `php artisan db:seed --class=UsuarioSeeder --force`. Con datos previos: sección 3.
4. `php artisan storage:link` y `php artisan optimize`.
5. El servidor web apunta a `public/`.
6. Respaldar la base de datos y `storage/app`.

Antes de desplegar, revisar en [Pendientes](#15-pendientes) `nixpacks.toml` y `envProduccion`.

## 5. Roles y permisos

Solo **Administrador** y **Estudiante**; un rol por usuario. No hay pantallas de roles ni permisos: se definen en `database/seeders/RoleSeeder.php`. El menú (`app/Helpers/MenuHelper.php`) muestra solo lo permitido y las rutas lo exigen en el servidor.

| Pantalla | Administrador | Estudiante |
|---|:-:|:-:|
| Panel con cifras y gráficas | ✓ | |
| Panel con avance, banner, anuncios y proceso | | ✓ |
| Calendario | ✓ | |
| Pruebas, contratos, formularios, matriculados, estados, comprobantes | ✓ | |
| Usuarios, información del colegio, logos | ✓ | |
| Formulario y prueba propios | | ✓ |
| Documentos requeridos | ✓ (por enlace) | ✓ |
| Curso de verano | Gestiona y filtra | Solo consulta |
| Mensajería | Con cualquiera, con adjuntos | Solo con administradores, sin adjuntos |
| Notificaciones, perfil, contraseña | ✓ | ✓ |

Permisos de administrador (prefijo `admin.`): `users.index|create|store|update|destroy|edit|configuracion`, `roles.index`, `permisos.index`, `area.dashboard`, `anuncios.edit`, `pruebas.index`, `pruebas.aprobacion`, `formularios.index`, `matriculados.index`, `estados.index`, `comprobantes.index`, `mensajeria.archivos`, `view.notificaciones`, `messages.destroy`, `verano.gestionar`, `informacion.editar`, `logos.editar`, `calendario.gestionar`.
De estudiante (prefijo `users.`): `formulario.header|index|documentos`, `prueba.index`. Compartido: `admin.notifications.messages`.

`app/Policies/UserPolicy.php`:

- `delete`: solo estudiantes, nunca la propia cuenta. Los administradores se desactivan.
- `toggle` (activar, desactivar, restablecer): no sobre la propia cuenta.
- `changeRole`: no sobre la propia cuenta **ni sobre un estudiante**.

## 6. El proceso de matrícula

`app/Enums/EstadoMatricula.php`; el valor es `users.estado_id`.

| # | Paso | Se muestra como | Cómo se avanza | Aviso automático |
|:-:|---|---|---|---|
| 1 | Creación de Usuario | Prueba pendiente | El administrador crea el usuario. | Correo de credenciales + mensaje de bienvenida y notificación (solo estudiantes) |
| 2 | Prueba Psicológica | Contrato pendiente | El administrador sube el PDF. | Al estudiante |
| 3 | Firma de Contrato | Formulario pendiente | Firmado el contrato, habilita el formulario. | Al estudiante |
| 4 | Envío de Formulario | Por aprobar | El acudiente envía el formulario con el comprobante. | Notificación a administradores |
| 5 | Matriculado | Matriculado | El administrador aprueba. | Al estudiante |

- **Devolver para corrección** (paso 4): vuelve al paso 3 con una observación; al reenviar se actualiza el mismo registro sin volver a subir los archivos que ya están.
- **Estudiante no aceptado:** se desactiva su usuario en cualquier paso.
- Al aprobar, se actualizan el año y el grado del usuario según el formulario.
- El cambio de paso lo hacen los observers (`PruebaObserver`, `FormularioObserver`) y los avisos salen por eventos hacia `app/Listeners/EnviarAvisosDelProceso.php` (textos incluidos ahí).

## 7. Módulos

**Inicio de sesión.** Página principal `/`. Panel celeste con logo y "Sistema de Matrícula Estudiantil de Educación Preescolar y Básica" a la **izquierda**, formulario a la **derecha** (en móvil, logo encima). Sin "Recordarme". `autocomplete="off"`. Los desactivados no entran. Layout: `layouts/acceso.blade.php`.

**Primer ingreso.** Con contraseña temporal, cualquier pantalla redirige a `/cambiar-contrasena` y esa pantalla **no tiene botón "Cerrar sesión"** (se quitó a pedido). Al cambiarla entra al panel. Voluntariamente, la misma pantalla muestra "Volver al panel".

**Panel.** Administrador: filtros por año, grado y rango de registro; cuatro cifras, tres gráficas, últimos formularios pendientes, últimas matrículas, banner, proceso y anuncios. Solo cuentan estudiantes activos. Estudiante: avance por pasos, banner, anuncios y proceso.

**Notificaciones.** Campana con las cinco últimas y contador; pantalla para abrirlas, marcarlas o quitarlas.

**Usuarios.** Paginada, recientes primero; filtros por año, nombre/correo, fechas y acceso; exporta Excel, PDF e impresión. Crear, editar, restablecer clave, activar/desactivar, eliminar.

- Contraseña temporal: primer nombre + primer apellido + `lubich$` + año actual, en minúsculas y sin acentos (ej. `anagomezlubich$2026`). En `app/Support/Clave.php`.
- Eliminar borra definitivamente al estudiante con formularios, pruebas, conversaciones y archivos.
- El administrador no cambia su rol, ni se desactiva ni se elimina. El rol de un estudiante está bloqueado (pantalla y servidor).
- Si falla el correo, el usuario queda creado y un aviso fijo muestra la contraseña temporal para entregarla a mano.

**Pruebas psicológicas.** Subir o reemplazar PDF (máx. 5 MB) con comentario; desactivar. El estudiante la ve y descarga.

**Contratos educativos.** Estudiantes con prueba disponible; habilitar formulario; desactivar.

**Formularios.** Pendientes de aprobación. Vista "Información de matrícula" con comprobante, PDF, impresión, aprobar o devolver.

**Formulario del acudiente.** Cuatro pasos (estudiante, padres, escolar, emergencia y pago). Exige datos de la madre o del padre y el comprobante. PDF/PNG/JPG hasta 5 MB.

**Matriculados.** Por defecto el año entrante. Ver formulario y exportar.

**Estados de usuarios.** Tarjetas por paso que cambian con los filtros y sirven de filtro; exporta.

**Comprobantes de pago.** Por defecto el año entrante. Ver, descargar, exportar. El "monto de referencia" suma el costo del grado de cada comprobante; no se lee del documento.

**Curso de verano.** Informativos PDF o imagen por grado. El administrador crea, edita, elimina y filtra; el estudiante solo consulta, descarga e imprime (sin filtro ni botones Filtrar/Limpiar).

**Mensajería.** Recibidos, enviados, papelera, búsqueda y no leídos. Hasta 4 adjuntos (solo administradores). A varios destinatarios, cada uno recibe una conversación privada.

**Documentos requeridos.** Documentos, costos, datos bancarios y contacto; PDF e impresión.

**Información del colegio.** Edita esos textos, el proceso de matrícula, el aviso de verano y el costo por grado; cada línea es un elemento de lista.

**Logos.** Cambiar o restaurar logo principal, ícono (pestaña del navegador) y banner. PNG, JPG o WEBP hasta 2 MB.

**Calendario.** Solo administradores. Vista mensual; crear, editar y eliminar eventos. Los estudiantes no ven los eventos en ningún sitio.

**Perfil.** Correo y teléfono confirmando la contraseña. Solo el administrador cambia su nombre.

## 8. Comportamiento común de la interfaz

Casi todo está en `resources/js/formularios.js`, `resources/js/app.js` y `resources/css/app.css`. **Respetar estas reglas: cada una la pidió el usuario.**

### Animación al enviar

| Dónde | Qué se ve |
|---|---|
| Usuarios: editar, restablecer clave, activar, desactivar, eliminar | Ventana centrada **"Procesando…"** (atributo `data-carga-popup` en el formulario) |
| Todo lo demás (login, cambiar contraseña, cerrar sesión, **crear usuario**, etc.) | Círculo girando **dentro del botón** |

No añadir la ventana "Procesando…" en otro sitio sin que se pida. En el modal de usuario, el atributo es dinámico: solo al editar.

### Confirmaciones

Con modal propio (`components/app/confirmar.blade.php`), nunca `window.confirm`. Atributos en el formulario: `data-confirmar="mensaje"` y opcionales `data-titulo`, `data-boton`, `data-peligro` (botón rojo).

### Errores de formulario

- Los formularios **dentro de un modal** y los marcados con `data-en-linea` se envían con `fetch`: si hay error, no se recarga ni se cierra, se conservan los datos y archivos, y cada error aparece corto debajo de su campo.
- Middleware `RespuestaFormulario`: con la cabecera `X-Formulario`, convierte la redirección en `{"ir": url}` para que el aviso de éxito llegue a la página destino. Los controladores siguen usando `back()->with(...)` normal.
- Con `data-en-linea`: formulario de matrícula (además salta al paso del error), redactar y responder mensaje, perfil, información del colegio y logos.
- Login y cambiar contraseña recargan normalmente; el error sale bajo el campo (`<x-app.alertas :errores="false" />` evita repetirlo).
- Los mensajes de `lang/es/validation.php` son **cortos a propósito** ("Campo obligatorio.", "Ya está registrado.").
- **Un formulario nuevo** dentro de `<x-app.modal>` ya funciona así; uno de página completa necesita `data-en-linea`.

### Avisos, impresión y menú

- El aviso de **éxito** se quita a los 3 segundos; las **advertencias** se quedan.
- Al imprimir se ocultan menú, cabecera, `button`, `.btn` y avisos (regla `@media print`). No poner contenido imprimible dentro de un botón. La fecha y la URL de los márgenes las pone el navegador.
- **Sin animación de entrada** en las pantallas. El estado del menú (`menu-cerrado` en `<html>`, guardado en `localStorage`) se aplica con un script en `layouts/base.blade.php` antes de pintar. Se conserva el deslizamiento solo al pulsar el botón del menú, y la animación propia de los gráficos.
- El menú no reacciona al pasar el ratón.
- Los campos de fecha usan el selector nativo (con icono de calendario visible).

## 9. Seguridad

- Contraseñas cifradas. Nuevas: **mínimo 6 caracteres** y distinta de la actual (el usuario pidió quitar mayúsculas/números).
- Cambio obligatorio para usuarios creados o restablecidos.
- Límites: 5 fallos por correo e IP y 10 envíos por minuto en el login; 6 por minuto al cambiar contraseña y perfil; 20 por minuto al enviar mensajes.
- CSRF, consultas parametrizadas, salida escapada.
- Se cierra la sesión si el usuario es desactivado; al cambiar la contraseña se cierran las demás.
- Pruebas, comprobantes, diagnósticos y adjuntos en `storage/app/private`, solo para su dueño o un administrador (`/archivos/...`).
- Archivos validados por tipo y tamaño, con nombre aleatorio. No se aceptan logos SVG.
- Cabeceras `X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy`. En producción se fuerza HTTPS.

## 10. Base de datos

| Tabla | Campos principales |
|---|---|
| `users` | `estado_id`, `grado_id`, `name`, `apellido`, `telefono`, `email` (único), `password`, `activo`, `must_change_password`, `anio_matricula` |
| `estados` | Los cinco pasos |
| `grados` | `nombre_grado`, `costo_matricula` |
| `formulario_matricula` | Datos del estudiante, padres, escolar y emergencia; `firma`, `anio_escolar`, `aprobado`, `observacion` |
| `documentos_formulario` | `formulario_id`, `user_id`, `ruta_documento`, `categoria_documento` (`comprobante_pago` u otro = diagnóstico) |
| `pruebas` | PDF y comentario por usuario |
| `threads`, `messages`, `participants`, `archivos_messenger` | Mensajería |
| `notifications` | Notificaciones |
| `anuncios_clia` | `titulo`, `contenido`, imagen |
| `curso_veranos` | `nombre_grado`, archivo |
| `secciones_informativas` | `clave`, `titulo`, `contenido` |
| `ajustes` | `clave`, `valor` (logos) |
| `eventos` | `titulo`, `descripcion`, `fecha`, `hora` |

Los correos y cédulas de los padres no son únicos (hermanos).

## 11. Estructura del código

```
app/
├── Console/Commands/ImportarSistemaAnterior.php   (clia:importar)
├── Enums/EstadoMatricula.php
├── Events/, Listeners/EnviarAvisosDelProceso.php  avisos automáticos
├── Helpers/MenuHelper.php                          menú lateral
├── Http/
│   ├── Controllers/  Admin/ (Anuncio, Comprobante, Contenido, Contrato, Estado, Formulario,
│   │                 Listado base, Logo, Matriculado, Prueba, Usuario), Estudiante/, Auth/,
│   │                 Archivo, Calendario, Dashboard, Informacion, Mensaje, Notificacion, Perfil, Verano
│   ├── Middleware/   EnsureUsuarioActivo, EnsurePasswordCambiada, CabecerasSeguridad, RespuestaFormulario
│   └── Requests/     Auth/LoginRequest, UsuarioRequest, FormularioMatriculaRequest
├── Mail/CredencialesAcceso.php
├── Models/           User (scope filtrar), Ajuste (LOGOS), FormularioMatricula, Prueba, ...
├── Observers/        Formulario, Prueba, User
├── Policies/UserPolicy.php
├── Services/         Mensajeria, Credenciales (envío del correo)
└── Support/          CicloEscolar, Clave, Exportar
resources/
├── css/app.css       tema, clases .btn .campo .tarjeta .tabla .insignia, impresión, menú, gráficas
├── js/               app.js, formularios.js, components/graficas.js
└── views/
    ├── layouts/      base, app (con menú), acceso
    ├── components/app/  alertas, campo, confirmar, exportar, filtros, icono, modal, paso, stat, tabla
    ├── pages/        admin/, auth/, dashboard/, estudiante/, mensajes/, calendario, documentos,
    │                 notificaciones, perfil, verano
    └── exports/, mails/credenciales.blade.php, errors/
```

Ajustes relevantes: `bootstrap/app.php` (middleware), `app/Providers/AppServiceProvider.php` (observers, regla de contraseña, HTTPS), `config/app.php` (`admin.email`, `admin.password`).

**Añadir una pantalla:** ruta en `routes/web.php`, controlador, vista en `resources/views/pages/`, entrada en `MenuHelper` y, si es restringida, permiso en `RoleSeeder`; luego `php artisan db:seed --class=RoleSeeder` y `php artisan permission:cache-reset`.

## 12. Rutas

Todas salvo el login requieren sesión activa (`auth`, `activo`) y contraseña ya cambiada (`password.changed`). Lista completa: `php artisan route:list --except-vendor`.

| Ruta | Contenido |
|---|---|
| `/`, `/login`, `/logout`, `/cambiar-contrasena` | Acceso |
| `/dashboard`, `/perfil`, `/notificaciones` | General |
| `/calendario` (`can:admin.calendario.gestionar`) | Calendario |
| `/mensajes`, `/curso-verano`, `/documentos-requeridos` | Comunicación e información |
| `/mi-matricula/formulario`, `/mi-matricula/formulario/completar`, `/mi-matricula/prueba` | Estudiante |
| `/admin/{usuarios,pruebas,contratos,formularios,matriculados,estados,comprobantes,informacion,logos}` | Administrador |
| `/admin/{anuncios,eventos,verano}` | Altas, cambios y bajas |
| `/archivos/...` | Descargas protegidas |

## 13. Pruebas y verificación

```bash
php artisan test          # MySQL, base clia_matricula_test (se vacía)
npm run build
vendor/bin/pint --dirty
```

Última ejecución: **37 pruebas aprobadas** (`tests/Feature/`: `Acceso`, `Usuarios`, `ProcesoMatricula`, `ContenidoYMensajes`).

**Comprobaciones en navegador hechas por el asistente** (Edge sin ventana contra la base de pruebas): primer ingreso y cambio de contraseña; acciones de Usuarios con sus modales y animaciones; impresión de "Información de matrícula" y "Documentos requeridos"; errores dentro de los formularios; menú sin deslizamiento en escritorio y móvil. Los scripts eran temporales y **no están en el proyecto**.

Cómo repetir una prueba así: `DB_DATABASE=clia_matricula_test php artisan migrate:fresh --seed`, servir en otro puerto (desde `public/`: `php -S 127.0.0.1:8123 ../vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php`), `npm run build` con `public/hot` apartado, y manejar Edge por su puerto de depuración (DevTools Protocol) desde Node.

**Sin verificar en navegador:**

- Errores en "devolver formulario" y "responder mensaje" (usan el mismo mecanismo que los demás).
- Calendario oculto y curso de verano sin filtro para el estudiante (cubierto por pruebas automáticas, no visto en navegador).
- El botón "Imprimir" del curso de verano, sobre todo con PDF.

**Sin pruebas automáticas:** envío real por SMTP, comando `clia:importar` (se ejecutó una vez y se revisaron los conteos), JavaScript y apariencia.

## 14. Historial de cambios y decisiones

### 14.1 Migración inicial (14 módulos)

Implementados los módulos de `DetallesPlantilla.txt`, importación de datos, pruebas y documentación. Cambios respecto al sistema anterior:

- Pruebas y comprobantes dejan de ser públicos.
- Padres sin correo/cédula únicos.
- Devolver formulario para corrección.
- Cambio obligatorio de contraseña y restablecimiento.
- Textos, costos y logos editables; calendario con eventos.
- Sin pantallas de roles y permisos.

### 14.2 Login y limpieza

- Logo pequeño y texto nuevo en el login; luego logo a la izquierda y formulario a la derecha.
- `autocomplete="off"` en login y primer acceso.
- Contraseña: mínimo 6, sin exigir mayúsculas ni números; quitado el texto explicativo.
- `AdminSeeder` eliminado; creado `UsuarioSeeder` (administrador y estudiante).
- Quitados componentes, imágenes, estilos, clases PHP y paquetes npm de la plantilla sin uso; `AGENTS.md` reescrito. Se conservaron los estilos de ApexCharts.

### 14.3 Impresión y Usuarios

- Impresión sin botones, menú ni cabecera.
- Modales para restablecer, desactivar y eliminar (reemplazan todos los diálogos del navegador).
- Rol de estudiante bloqueado.
- Aviso de éxito de 3 segundos.
- "Procesando…" solo en las acciones de Usuarios; en el resto, animación en el botón (incluidos login, cambiar contraseña, cerrar sesión y crear usuario).
- Quitado "Cerrar sesión" del cambio de contraseña del primer ingreso.

### 14.4 Rol Estudiante

- Sin acceso al Calendario (menú y ruta).
- Curso de verano sin filtro ni botones Filtrar/Limpiar.

### 14.5 Animación de entrada y errores (último cambio, **falta que el usuario lo pruebe**)

- Quitado el deslizamiento al entrar a cada pantalla.
- Los errores ya no cierran el modal ni recargan el formulario; mensajes cortos bajo cada campo (nombre y apellido: "Use solo letras."; teléfono: "Use solo números y guiones.").
- Archivos nuevos: `resources/js/formularios.js`, `app/Http/Middleware/RespuestaFormulario.php`.

### 14.6 Decidido: no se implementará

- **Volver a matricular** a un estudiante ya matriculado: los matriculados quedan almacenados; el sistema es solo para nuevo ingreso.

## 15. Pendientes

### 15.1 Del usuario (lo hará él manualmente)

1. **Envío del correo al crear un usuario.** Nunca se ha probado con SMTP real: en local está en `MAIL_MAILER=log`. Para probarlo, configurar en `.env` `MAIL_MAILER=smtp`, `MAIL_HOST`, `MAIL_PORT=465`, `MAIL_SCHEME=smtps`, `MAIL_USERNAME`, `MAIL_PASSWORD`, `MAIL_FROM_ADDRESS` (ejemplo en `.env.example`), luego `php artisan config:clear` y reiniciar `php artisan serve`. Probar también "Restablecer clave", que usa el mismo envío. Si falla, el detalle queda en `storage/logs/laravel.log`. Piezas: `app/Services/Credenciales.php`, `app/Mail/CredencialesAcceso.php`, `resources/views/mails/credenciales.blade.php`.
2. **Probar en el navegador todos los pasos** del proceso y de cada módulo, con ambos roles.
3. **Probar en el navegador los cambios recién hechos** (14.5): entrar a varias pantallas con el menú abierto y cerrado; provocar errores en crear/editar usuario, anuncio, evento, curso de verano, prueba psicológica, devolver formulario, matrícula del estudiante, mensajes, perfil, información del colegio y logos.

### 15.2 Antes de producción

- **`envProduccion` está en git con contraseñas reales** (base de datos y correo). Cambiar esas contraseñas, quitar el archivo del repositorio y considerar que sigue en el historial.
- **`nixpacks.toml` usa PHP 8.3** y `composer.json` exige 8.4: si se despliega con Nixpacks, fallará la instalación. Actualizar a `php84`.
- **No hay commit** de todo el trabajo (el repositorio tiene un solo commit, el inicial). No hacer commit sin que el usuario lo pida.
- Cambiar las contraseñas por defecto de los usuarios del seeder.

### 15.3 Por confirmar con el usuario

- **Mensaje de bienvenida** (mensajería): aún dice "Sistema de Matrícula para Nuevos Ingresos". En el login se cambió por "…Estudiantil de Educación Preescolar y Básica". ¿Se cambia también? (`EnviarAvisosDelProceso.php`)
- **Tabla "Pagos de Matrícula" en el panel:** el sistema viejo la tenía y el nuevo no. Los requisitos hablan de "Últimos de Matrícula", que se hizo como "Últimas matrículas".
- **Panel del estudiante:** muestra además una barra de avance; los requisitos pedían solo anuncios, banner e informativo.
- **Fórmula de la contraseña temporal:** se usó la de los requisitos; el sistema viejo genera `lubich$` + nombre + año. Es fácil de adivinar hasta que se cambia.
- **Contraseñas importadas:** no se obliga a cambiarlas salvo con `--forzar-cambio`.
- **ApexCharts:** los requisitos mencionan 4.1; se usa la 7.
- **Desactivar** está en Usuarios, Pruebas y Contratos; no en Formularios ni Estados.

### 15.4 Limitaciones conocidas

- Sin recuperación de contraseña por correo; la restablece el administrador.
- Los avisos del proceso llegan por mensajería y notificación interna, no por correo.
- En el primer ingreso no se puede cerrar sesión sin cambiar la contraseña (cuidado en computadoras compartidas).
- `composer run dev` viene de la plantilla (`queue:listen` y `pail`) y `pail` no funciona en Windows: usar `php artisan serve` y `npm run dev`.
- `README.md` sigue siendo el de la plantilla.
