<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * Formularios que se envían sin recargar la página (resources/js/formularios.js): en vez de
 * redirigir se devuelve el destino, para que el aviso de éxito siga disponible al llegar.
 */
class RespuestaFormulario
{
    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);

        if ($request->hasHeader('X-Formulario') && $response instanceof RedirectResponse) {
            return response()->json(['ir' => $response->getTargetUrl()]);
        }

        return $response;
    }
}
