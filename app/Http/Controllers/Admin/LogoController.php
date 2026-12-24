<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ajuste;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class LogoController extends Controller
{
    public function edit()
    {
        return view('pages.admin.logos', ['title' => 'Logos del sistema', 'logos' => Ajuste::LOGOS]);
    }

    public function update(Request $request, string $clave)
    {
        abort_unless(isset(Ajuste::LOGOS[$clave]), 404);
        // SVG queda excluido a propósito: puede contener scripts.
        $request->validate(['imagen' => ['required', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048']]);

        $this->borrar($clave);
        Ajuste::updateOrCreate(['clave' => $clave], ['valor' => $request->file('imagen')->store('logos', 'public')]);

        return back()->with('success', 'Logo actualizado en todo el sistema.');
    }

    public function destroy(string $clave)
    {
        abort_unless(isset(Ajuste::LOGOS[$clave]), 404);
        $this->borrar($clave);

        return back()->with('success', 'Se restauró el logo original.');
    }

    private function borrar(string $clave): void
    {
        if ($ajuste = Ajuste::find($clave)) {
            Storage::disk('public')->delete((string) $ajuste->valor);
            $ajuste->delete();
        }
    }
}
