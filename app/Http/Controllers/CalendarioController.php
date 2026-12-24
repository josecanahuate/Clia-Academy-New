<?php

namespace App\Http\Controllers;

use App\Models\Evento;
use Carbon\Carbon;
use Illuminate\Http\Request;

class CalendarioController extends Controller
{
    public function index(Request $request)
    {
        $pedido = $request->validate(['mes' => ['nullable', 'date_format:Y-m']])['mes'] ?? now()->format('Y-m');
        $mes = Carbon::createFromFormat('!Y-m', $pedido);
        $desde = $mes->copy()->startOfWeek(Carbon::MONDAY);
        $hasta = $mes->copy()->endOfMonth()->endOfWeek(Carbon::SUNDAY);

        return view('pages.calendario', [
            'title' => 'Calendario',
            'mes' => $mes,
            'dias' => collect($desde->daysUntil($hasta)),
            'eventos' => Evento::query()->whereBetween('fecha', [$desde->toDateString(), $hasta->toDateString()])
                ->orderBy('hora')->get()->groupBy(fn (Evento $e) => $e->fecha->toDateString()),
        ]);
    }

    public function store(Request $request)
    {
        Evento::create($this->datos($request) + ['user_id' => $request->user()->id]);

        return back()->with('success', 'Evento creado.');
    }

    public function update(Request $request, Evento $evento)
    {
        $evento->update($this->datos($request));

        return back()->with('success', 'Evento actualizado.');
    }

    public function destroy(Evento $evento)
    {
        $evento->delete();

        return back()->with('success', 'Evento eliminado.');
    }

    private function datos(Request $request): array
    {
        return $request->validate([
            'titulo' => ['required', 'string', 'max:100'],
            'descripcion' => ['nullable', 'string', 'max:500'],
            'fecha' => ['required', 'date'],
            'hora' => ['nullable', 'date_format:H:i'],
        ]);
    }
}
