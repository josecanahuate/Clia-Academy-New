<?php

namespace App\Http\Controllers;

use App\Models\ArchivoMensaje;
use App\Models\User;
use App\Services\Mensajeria;
use Cmgmyr\Messenger\Models\Message;
use Cmgmyr\Messenger\Models\Participant;
use Cmgmyr\Messenger\Models\Thread;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class MensajeController extends Controller
{
    public const CARPETAS = ['recibidos' => 'Recibidos', 'enviados' => 'Enviados', 'papelera' => 'Papelera'];

    public function index(Request $request, string $carpeta = 'recibidos')
    {
        $id = $request->user()->id;
        $f = $request->validate(['buscar' => ['nullable', 'string', 'max:100'], 'sin_leer' => ['nullable', 'boolean']]);
        $mia = fn ($q) => $q->where('participants.user_id', $id);

        $hilos = Thread::query()
            ->with(['participants' => fn ($q) => $q->withTrashed(), 'participants.user', 'messages' => fn ($q) => $q->latest('id')])
            ->when($carpeta === 'papelera',
                fn ($q) => $q->whereHas('participants', fn ($p) => $p->onlyTrashed()->where('participants.user_id', $id)),
                fn ($q) => $q->whereHas('participants', $mia))
            ->when($carpeta === 'recibidos', fn ($q) => $q->whereHas('messages', fn ($m) => $m->where('messages.user_id', '!=', $id)))
            ->when($carpeta === 'enviados', fn ($q) => $q->whereHas('messages', fn ($m) => $m->where('messages.user_id', $id)))
            ->when($f['buscar'] ?? null, function (Builder $q, $texto) {
                $like = '%'.addcslashes($texto, '%_\\').'%';
                $q->where(fn ($w) => $w->where('threads.subject', 'like', $like)
                    ->orWhereHas('participants.user', fn ($u) => $u->whereRaw("concat(users.name,' ',users.apellido) like ?", [$like])));
            })
            ->when($f['sin_leer'] ?? false, fn ($q) => $q->whereHas('participants', fn ($p) => $mia($p)
                ->where(fn ($w) => $w->whereNull('participants.last_read')->orWhereColumn('participants.last_read', '<', 'threads.updated_at'))))
            ->orderByDesc('threads.updated_at')->orderByDesc('threads.id')
            ->paginate(12)->withQueryString();

        return view('pages.mensajes.index', ['title' => self::CARPETAS[$carpeta], 'hilos' => $hilos, 'carpeta' => $carpeta, 'filtros' => $f]);
    }

    public function create(Request $request)
    {
        return view('pages.mensajes.crear', [
            'title' => 'Redactar mensaje',
            'destinatarios' => $this->destinatarios($request->user())->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request, Mensajeria $mensajeria)
    {
        $yo = $request->user();
        $datos = $request->validate([
            'destinatarios' => ['required', 'array', 'min:1'],
            'destinatarios.*' => ['integer', Rule::in($this->destinatarios($yo)->pluck('id')->all())],
            'asunto' => ['required', 'string', 'max:150'],
            'mensaje' => ['required', 'string', 'max:5000'],
        ] + $this->reglasArchivos($yo));

        // Cada destinatario recibe su propia conversación (no ve a los demás).
        foreach (array_unique($datos['destinatarios']) as $destinatario) {
            $mensajeria->enviar($yo, [(int) $destinatario], $datos['asunto'], $datos['mensaje'], $request->file('archivos', []));
        }

        return redirect()->route('mensajes.index', 'enviados')->with('success', 'Mensaje enviado.');
    }

    public function show(Request $request, int $hilo)
    {
        [$thread, $participante] = $this->mio($request, $hilo);
        $participante->update(['last_read' => now()]);
        $mensajes = $thread->messages()->with('user')->orderBy('id')->get();

        return view('pages.mensajes.ver', [
            'title' => $thread->subject,
            'hilo' => $thread,
            'mensajes' => $mensajes,
            'adjuntos' => ArchivoMensaje::whereIn('message_id', $mensajes->pluck('id'))->get()->groupBy('message_id'),
            'enPapelera' => $participante->trashed(),
        ]);
    }

    public function responder(Request $request, int $hilo, Mensajeria $mensajeria)
    {
        [$thread] = $this->mio($request, $hilo);
        $datos = $request->validate(['mensaje' => ['required', 'string', 'max:5000']] + $this->reglasArchivos($request->user()));
        $mensajeria->responder($thread, $request->user(), $datos['mensaje'], $request->file('archivos', []));

        return back()->with('success', 'Respuesta enviada.');
    }

    public function papelera(Request $request, int $hilo)
    {
        [, $participante] = $this->mio($request, $hilo);
        $participante->delete();

        return redirect()->route('mensajes.index')->with('success', 'Conversación enviada a la papelera.');
    }

    public function restaurar(Request $request, int $hilo)
    {
        [, $participante] = $this->mio($request, $hilo);
        $participante->restore();

        return redirect()->route('mensajes.index')->with('success', 'Conversación restaurada.');
    }

    /** Quita definitivamente la conversación para este usuario; se borra del todo cuando no queda nadie. */
    public function destroy(Request $request, int $hilo)
    {
        [$thread, $participante] = $this->mio($request, $hilo);
        $participante->forceDelete();

        if (! $thread->participants()->withTrashed()->exists()) {
            Storage::disk('local')->delete(ArchivoMensaje::whereIn('message_id', $thread->messages()->withTrashed()->pluck('id'))->pluck('ruta_documento')->all());
            $thread->forceDelete();
        }

        return redirect()->route('mensajes.index', 'papelera')->with('success', 'Conversación eliminada.');
    }

    public function adjunto(Request $request, ArchivoMensaje $archivo)
    {
        $thread = Message::findOrFail($archivo->message_id)->thread_id;
        $this->mio($request, $thread);

        return Storage::disk('local')->download($archivo->ruta_documento, $archivo->nombre_archivo);
    }

    /** @return array{0: Thread, 1: Participant} Solo participantes; para cualquier otro es 404. */
    private function mio(Request $request, int $hilo): array
    {
        $participante = Participant::withTrashed()->where('thread_id', $hilo)->where('user_id', $request->user()->id)->firstOrFail();

        return [Thread::findOrFail($hilo), $participante];
    }

    /** Los estudiantes solo pueden escribir a administradores. */
    private function destinatarios(User $yo): Builder
    {
        $query = User::query()->activos()->whereKeyNot($yo->id);

        return $yo->esAdministrador() ? $query : $query->administradores();
    }

    private function reglasArchivos(User $yo): array
    {
        return $yo->can('admin.mensajeria.archivos')
            ? ['archivos' => ['nullable', 'array', 'max:4'], 'archivos.*' => ['file', 'mimes:pdf,png,jpg,jpeg', 'max:5120']]
            : ['archivos' => ['prohibited']];
    }
}
