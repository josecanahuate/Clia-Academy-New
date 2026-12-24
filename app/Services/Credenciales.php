<?php

namespace App\Services;

use App\Mail\CredencialesAcceso;
use App\Models\User;
use Illuminate\Support\Facades\Mail;
use Throwable;

class Credenciales
{
    /** Devuelve false si el servidor de correo falla; el usuario ya queda creado. */
    public static function enviar(User $usuario, string $clave, bool $restablecida = false): bool
    {
        try {
            Mail::to($usuario->email)->send(new CredencialesAcceso($usuario, $clave, $restablecida));

            return true;
        } catch (Throwable $e) {
            report($e);

            return false;
        }
    }
}
