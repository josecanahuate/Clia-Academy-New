<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificacionController extends Controller
{
    public function index(Request $request)
    {
        return view('pages.notificaciones', [
            'title' => 'Notificaciones',
            'notificaciones' => $request->user()->notifications()->paginate(15),
        ]);
    }

    public function abrir(Request $request, string $id)
    {
        $aviso = $request->user()->notifications()->findOrFail($id);
        $aviso->markAsRead();

        return redirect($aviso->data['url'] ?? route('notificaciones.index'));
    }

    public function leerTodas(Request $request)
    {
        $request->user()->unreadNotifications()->update(['read_at' => now()]);

        return back();
    }

    public function destroy(Request $request, string $id)
    {
        $request->user()->notifications()->findOrFail($id)->delete();

        return back()->with('success', 'Notificación eliminada.');
    }
}
