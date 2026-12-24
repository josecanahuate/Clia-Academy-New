<!DOCTYPE html>
<html lang="es"><head><meta charset="utf-8">
<style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1d2939; }
    h1 { font-size: 16px; color: #2b7a86; }
    h2 { font-size: 13px; color: #2b7a86; margin: 14px 0 0; }
    table { font-size: 11px !important; }
</style></head>
<body>
    <h1>Formulario de Matrícula {{ $formulario->anio_escolar }} — {{ $formulario->nombre_estudiante }}</h1>
    @include('exports._ficha')
</body></html>
