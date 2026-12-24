<?php

namespace App\Listeners;

use App\Events\EstudianteMatriculado;
use App\Events\FormularioEnviado;
use App\Events\FormularioHabilitado;
use App\Events\PruebaSubida;
use App\Events\UsuarioCreado;
use App\Models\User;
use App\Notifications\AvisoSistema;
use App\Services\Mensajeria;
use Illuminate\Support\Facades\Notification;

/** Mensajes internos y notificaciones automáticas de cada paso (Laravel descubre los métodos handle*). */
class EnviarAvisosDelProceso
{
    private const FIRMA = "Atentamente,\nEquipo Administrativo del Colegio Chiara Lubich Academy.";

    public function __construct(private Mensajeria $mensajeria) {}

    public function handleBienvenida(UsuarioCreado $evento): void
    {
        $this->avisar($evento->usuario, 'Mensaje de Bienvenida', route('dashboard'),
            "Le damos la más cordial bienvenida al Sistema de Matrícula para Nuevos Ingresos del Colegio Chiara Lubich Academy. A través de este medio gestionaremos el proceso de matrícula del/la estudiante.\n\n"
            ."El proceso se llevará a cabo en las siguientes etapas:\n\n"
            ."1. Entrevista con la directora.\n2. Prueba psicológica.\n"
            ."3. Firma del contrato educativo en las instalaciones del colegio y entrega de los documentos requeridos.\n"
            ."4. Completar el formulario y adjuntar el comprobante de pago de matrícula.\n\n"
            .'Quedamos a su disposición para cualquier consulta.');
    }

    public function handlePrueba(PruebaSubida $evento): void
    {
        $this->avisar($evento->usuario, 'Prueba Psicológica disponible', route('estudiante.prueba'),
            'Le informamos que la Prueba Psicológica ya se encuentra disponible y puede consultarla en la sección de Prueba. '
            .'Para continuar con el proceso de matrícula es necesario acudir al Colegio para firmar el contrato de Servicios Educativos y entregar los documentos físicos del estudiante.');
    }

    public function handleFormulario(FormularioHabilitado $evento): void
    {
        $this->avisar($evento->usuario, 'Formulario de Matrícula disponible', route('estudiante.formulario'),
            'Le informamos que el Formulario de Matrícula ya se encuentra disponible en la sección de Formulario. '
            .'En el último paso se le solicitará adjuntar el comprobante de pago de matrícula; sin este documento no podrá completar el envío.');
    }

    public function handleMatriculado(EstudianteMatriculado $evento): void
    {
        $this->avisar($evento->usuario, 'Matrícula aprobada', route('estudiante.formulario'),
            'Nos complace informarle que la matrícula del/la estudiante ha sido aprobada. ¡Bienvenidos a Chiara Lubich Academy!');
    }

    public function handleEnviado(FormularioEnviado $evento): void
    {
        Notification::send(User::administradores()->activos()->get(), new AvisoSistema(
            'Formulario recibido',
            $evento->usuario->nombreCompleto().' envió el formulario de matrícula.',
            route('admin.formularios.index'),
        ));
    }

    private function avisar(User $usuario, string $asunto, string $url, string $texto): void
    {
        $remitente = auth()->user()?->esAdministrador()
            ? auth()->user()
            : User::administradores()->activos()->orderBy('id')->first();

        if ($remitente) {
            $this->mensajeria->enviar($remitente, [$usuario->id], $asunto,
                "Estimado/a {$usuario->nombreCompleto()}:\n\n{$texto}\n\n".self::FIRMA);
        }

        $usuario->notify(new AvisoSistema($asunto, 'Revise su mensajería para más detalles.', $url));
    }
}
