<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Aprendices</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; color: #222; }
        .resumen { display: flex; gap: 16px; margin: 16px 0; }
        .card { border: 1px solid #ccc; padding: 10px 16px; border-radius: 6px; background: #f9f9f9; }
        .filtros { display: flex; gap: 10px; align-items: center; margin-bottom: 16px; flex-wrap: wrap; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #333; padding: 8px; text-align: left; }
        th { background-color: #f0f0f0; }
        .acciones { margin-bottom: 16px; display: flex; gap: 10px; align-items: center; }
        @media print {
            .no-print { display: none !important; }
            body { margin: 0; }
        }
    </style>
</head>
<body>
    <div class="acciones no-print">
        <button type="button" onclick="window.print()">Imprimir / Guardar PDF</button>
        <a href="{{ url('/aprendices') }}">Volver al listado</a>
    </div>

    <h1>Reporte de Aprendices</h1>
    <p>Fecha de generación: {{ now()->format('Y-m-d H:i') }} | Mostrando: {{ $aprendices->count() }} registro(s)</p>

    <div class="resumen">
        <div class="card"><strong>Total registrados:</strong> {{ $totalGeneral }}</div>
        <div class="card"><strong>Activos:</strong> {{ $totalActivos }}</div>
        <div class="card"><strong>Inactivos:</strong> {{ $totalInactivos }}</div>
    </div>

    <form method="GET" action="{{ route('aprendices.reporte') }}" class="filtros no-print">
        <label for="estado">Estado:</label>
        <select name="estado" id="estado">
            <option value="">Todos</option>
            <option value="Activo" {{ ($estado ?? '') === 'Activo' ? 'selected' : '' }}>Activo</option>
            <option value="Inactivo" {{ ($estado ?? '') === 'Inactivo' ? 'selected' : '' }}>Inactivo</option>
        </select>

        <label for="ficha">Ficha / Programa:</label>
        <input type="text" name="ficha" id="ficha" value="{{ $ficha ?? '' }}" placeholder="Ej: 3478025">

        <button type="submit">Filtrar</button>
        <a href="{{ route('aprendices.reporte') }}">Limpiar</a>
    </form>

    <table>
        <thead>
            <tr>
                <th>Documento</th>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Ficha / Programa</th>
                <th>Estado</th>
            </tr>
        </thead>
        <tbody>
            @forelse($aprendices as $aprendiz)
                <tr>
                    <td>{{ $aprendiz->documento }}</td>
                    <td>{{ $aprendiz->nombre }}</td>
                    <td>{{ $aprendiz->correo }}</td>
                    <td>{{ $aprendiz->ficha }}</td>
                    <td>{{ $aprendiz->estado }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">No hay aprendices que coincidan con el filtro.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>