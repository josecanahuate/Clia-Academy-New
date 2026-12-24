<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class PasswordController extends Controller
{
    public function edit(Request $request)
    {
        return view('pages.auth.cambiar-password', ['title' => 'Cambiar contraseña', 'obligatorio' => $request->user()->must_change_password]);
    }

    public function update(Request $request)
    {
        $datos = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', 'different:current_password', 'max:100', Password::defaults()],
        ]);

        $request->user()->update(['password' => $datos['password'], 'must_change_password' => false]);
        Auth::logoutOtherDevices($datos['password']);
        $request->session()->regenerate();

        return redirect()->route('dashboard')->with('success', 'Contraseña actualizada.');
    }
}
