<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PerfilController extends Controller
{
    public function edit(Request $request)
    {
        return view('pages.perfil', ['title' => 'Perfil', 'usuario' => $request->user()->load('grado')]);
    }

    public function update(Request $request)
    {
        // El estudiante no puede cambiar su nombre: lo gestiona administración.
        $reglas = [
            'telefono' => ['required', 'string', 'max:20', 'regex:/^[0-9+()\s-]+$/'],
            'email' => ['required', 'email:rfc', 'max:150', Rule::unique('users')->ignore($request->user())],
            'current_password' => ['required', 'current_password'],
        ];

        if ($request->user()->esAdministrador()) {
            $reglas += ['name' => ['required', 'string', 'max:100'], 'apellido' => ['required', 'string', 'max:100']];
        }

        $datos = $request->validate($reglas);
        unset($datos['current_password']);
        $datos['email'] = mb_strtolower($datos['email']);
        $request->user()->update($datos);

        return back()->with('success', 'Perfil actualizado.');
    }
}
