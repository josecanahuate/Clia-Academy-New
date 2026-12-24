<!DOCTYPE html>
<html lang="es"><body style="margin:0; background:#f4f6f8; font-family:Arial, Helvetica, sans-serif; color:#1d2939">
<table width="100%" cellpadding="0" cellspacing="0" style="padding:24px 0"><tr><td align="center">
    <table width="560" cellpadding="0" cellspacing="0" style="max-width:94%; background:#ffffff; border-radius:12px; overflow:hidden">
        <tr><td style="background:#3D9DAB; height:8px"></td></tr>
        <tr><td style="padding:28px">
            <h1 style="font-size:20px; margin:0 0 12px">Hola, {{ $usuario->name }}</h1>
            <p style="font-size:14px; line-height:1.6">
                @if ($esRestablecimiento)
                    Se restableció su contraseña del Sistema de Matrícula de <strong>Chiara Lubich Academy</strong>.
                @else
                    Su acceso al Sistema de Matrícula de <strong>Chiara Lubich Academy</strong> se activó con éxito.
                @endif
            </p>
            <table cellpadding="6" style="font-size:14px; width:100%; border:1px solid #e4e7ec; border-radius:8px">
                <tr><td style="color:#667085">Nombre</td><td>{{ $usuario->nombreCompleto() }}</td></tr>
                <tr><td style="color:#667085">Correo</td><td>{{ $usuario->email }}</td></tr>
                <tr><td style="color:#667085">Contraseña temporal</td><td><strong>{{ $clave }}</strong></td></tr>
            </table>
            <p style="font-size:13px; color:#667085">Al ingresar se le pedirá crear una contraseña propia. No comparta este correo con nadie.</p>
            <p style="text-align:center; margin:24px 0"><a href="{{ route('login') }}" style="background:#3D9DAB; color:#ffffff; padding:11px 28px; border-radius:8px; text-decoration:none; font-size:14px">Acceder</a></p>
            <p style="font-size:12px; color:#667085">¿Necesita ayuda? Escriba a webcliapanama@gmail.com.</p>
        </td></tr>
    </table>
</td></tr></table>
</body></html>
