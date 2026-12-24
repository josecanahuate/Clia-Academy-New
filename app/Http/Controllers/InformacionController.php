<?php

namespace App\Http\Controllers;

use App\Models\Grado;
use App\Models\SeccionInformativa;
use Barryvdh\DomPDF\Facade\Pdf;

class InformacionController extends Controller
{
    public function documentos()
    {
        return view('pages.documentos', ['title' => 'Documentos requeridos'] + $this->datos());
    }

    public function pdf()
    {
        return Pdf::loadView('exports.documentos', $this->datos())->setPaper('letter')->download('documentos-requeridos.pdf');
    }

    private function datos(): array
    {
        return ['secciones' => SeccionInformativa::all()->keyBy('clave'), 'grados' => Grado::orderBy('id')->get()];
    }
}
