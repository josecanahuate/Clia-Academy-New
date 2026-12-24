<?php

namespace App\Http\Controllers\Estudiante;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PruebaController extends Controller
{
    public function index(Request $request)
    {
        $usuario = $request->user()->load(['grado', 'prueba']);

        return view('pages.estudiante.prueba', ['title' => 'Prueba Psicológica', 'usuario' => $usuario, 'prueba' => $usuario->prueba]);
    }
}
