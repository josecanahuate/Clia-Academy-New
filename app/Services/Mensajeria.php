<?php

namespace App\Services;

use App\Models\ArchivoMensaje;
use App\Models\User;
use Cmgmyr\Messenger\Models\Message;
use Cmgmyr\Messenger\Models\Participant;
use Cmgmyr\Messenger\Models\Thread;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class Mensajeria
{
    /**
     * @param  array<int>  $destinatarios
     * @param  array<UploadedFile>  $archivos
     */
    public function enviar(User $remitente, array $destinatarios, string $asunto, string $cuerpo, array $archivos = []): Thread
    {
        return DB::transaction(function () use ($remitente, $destinatarios, $asunto, $cuerpo, $archivos) {
            $hilo = Thread::create(['subject' => $asunto]);

            $this->agregarMensaje($hilo, $remitente, $cuerpo, $archivos);
            $hilo->addParticipant(array_values(array_diff(array_unique($destinatarios), [$remitente->id])) ?: [$remitente->id]);

            return $hilo;
        });
    }

    public function responder(Thread $hilo, User $remitente, string $cuerpo, array $archivos = []): void
    {
        DB::transaction(function () use ($hilo, $remitente, $cuerpo, $archivos) {
            $hilo->activateAllParticipants();
            $this->agregarMensaje($hilo, $remitente, $cuerpo, $archivos);
            $hilo->touch();
        });
    }

    private function agregarMensaje(Thread $hilo, User $remitente, string $cuerpo, array $archivos): void
    {
        $mensaje = Message::create(['thread_id' => $hilo->id, 'user_id' => $remitente->id, 'body' => $cuerpo]);

        foreach ($archivos as $archivo) {
            ArchivoMensaje::create([
                'message_id' => $mensaje->id,
                'user_id' => $remitente->id,
                'nombre_archivo' => mb_substr($archivo->getClientOriginalName(), -200),
                'tipo_documento' => $archivo->getMimeType(),
                'ruta_documento' => $archivo->store('mensajeria', 'local'),
                'peso_archivo' => $archivo->getSize(),
            ]);
        }

        Participant::query()->updateOrCreate(
            ['thread_id' => $hilo->id, 'user_id' => $remitente->id],
            ['last_read' => now()->addSecond()],
        );
    }
}
