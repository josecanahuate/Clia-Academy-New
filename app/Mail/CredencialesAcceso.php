<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class CredencialesAcceso extends Mailable
{
    public function __construct(public User $usuario, public string $clave, public bool $esRestablecimiento = false) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: $this->esRestablecimiento ? 'Contraseña restablecida' : 'Credenciales de Acceso');
    }

    public function content(): Content
    {
        return new Content(view: 'mails.credenciales');
    }
}
