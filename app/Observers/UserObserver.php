<?php

namespace App\Observers;

use App\Models\ArchivoMensaje;
use App\Models\User;
use Cmgmyr\Messenger\Models\Thread;
use Illuminate\Support\Facades\Storage;

class UserObserver
{
    /** Al eliminar un usuario se borran sus archivos y conversaciones; el resto cae por cascada en la BD. */
    public function deleting(User $user): void
    {
        $hilos = Thread::withTrashed()
            ->whereHas('participants', fn ($q) => $q->withTrashed()->where('user_id', $user->id))
            ->pluck('id');

        $adjuntos = ArchivoMensaje::query()
            ->whereIn('message_id', fn ($q) => $q->select('id')->from('messages')->whereIn('thread_id', $hilos))
            ->pluck('ruta_documento');

        Storage::disk('local')->delete([
            ...$user->pruebas()->pluck('ruta_prueba'),
            ...$user->documentos()->pluck('ruta_documento'),
            ...$adjuntos,
        ]);

        // La cascada de la BD elimina mensajes, participantes y adjuntos.
        Thread::withTrashed()->whereIn('id', $hilos)->forceDelete();
        $user->notifications()->delete();
    }
}
