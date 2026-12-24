<!DOCTYPE html>
<html lang="es"><head><meta charset="utf-8"><title>{{ $titulo }}</title>
<style>
    body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 10px; color: #1d2939; }
    h1 { font-size: 15px; color: #2b7a86; margin: 0 0 4px; }
    table { width: 100%; border-collapse: collapse; margin-top: 10px; }
    th, td { border: 1px solid #d0d5dd; padding: 4px 6px; text-align: left; }
    th { background: #e7f5f6; }
</style></head>
<body>
    <h1>{{ $titulo }}</h1>
    <div>Chiara Lubich Academy · {{ now()->format('d/m/Y H:i') }} · {{ count($filas) }} registros</div>
    <table>
        <thead><tr>@foreach ($encabezados as $e)<th>{{ $e }}</th>@endforeach</tr></thead>
        <tbody>@foreach ($filas as $fila)<tr>@foreach ($fila as $v)<td>{{ $v }}</td>@endforeach</tr>@endforeach</tbody>
    </table>
    @if ($imprimir)<script>window.addEventListener('load', () => window.print());</script>@endif
</body></html>
