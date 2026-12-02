<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Aprendices - Gestión de Aprendices</title>
</head>
<body>
    <h1>Gestión de Aprendices</h1>

    <p>
        <a href="{{ route('panel') }}">Volver al panel</a> |
        <a href="{{ route('aprendices.create') }}">Nuevo aprendiz</a>
        <a href="{{ route('aprendices.reporte') }}" target="_blank">Generar reporte PDF</a>
    </p>

    @if (session('success'))
        <p><strong>{{ session('success') }}</strong></p>
    @endif

    <table border="1" cellpadding="6" cellspacing="0">
        <thead>
            <tr>
                <th>Documento</th>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Ficha</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($aprendices as $aprendiz)
                <tr>
                    <td>{{ $aprendiz->documento }}</td>
                    <td>{{ $aprendiz->nombre }}</td>
                    <td>{{ $aprendiz->correo }}</td>
                    <td>{{ $aprendiz->ficha }}</td>
                    <td>{{ $aprendiz->estado }}</td>
                    <td>
                        <a href="{{ route('aprendices.edit', $aprendiz) }}">Editar</a>

                        <form method="POST" action="{{ route('aprendices.destroy', $aprendiz) }}" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('¿Eliminar este registro?')">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">No hay aprendices registrados todavía.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>