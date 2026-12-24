<!DOCTYPE html>
<html lang="es"><head><meta charset="utf-8">
<style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1d2939; }
    h1 { font-size: 16px; color: #2b7a86; }
    h2 { font-size: 13px; color: #2b7a86; margin-bottom: 4px; }
    li { margin-bottom: 3px; }
</style></head>
<body>
    <h1>Chiara Lubich Academy</h1>
    @foreach (['documentos_requeridos', 'nota_documentos', 'informacion_bancaria'] as $clave)
        @if ($s = $secciones->get($clave))
            <h2>{{ $s->titulo }}</h2>
            <ol>@foreach ($s->lineas() as $l)<li>{{ $l }}</li>@endforeach</ol>
        @endif
    @endforeach
    <h2>Costo de Matrícula</h2>
    @foreach ($grados as $g)<div>{{ $g->nombre_grado }}: B/. {{ $g->costo_matricula }}</div>@endforeach
    @if ($s = $secciones->get('contacto'))
        <h2>{{ $s->titulo }}</h2>
        @foreach ($s->lineas() as $l)<div>{{ $l }}</div>@endforeach
    @endif
</body></html>
