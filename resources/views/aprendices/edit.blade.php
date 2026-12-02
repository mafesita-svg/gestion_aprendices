<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Aprendiz</title>
</head>
<body>
    <h1>Editar Aprendiz</h1>
    <p><a href="{{ route('aprendices.index') }}">Volver al listado</a></p>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('aprendices.update', $aprendiz) }}">
        @csrf
        @method('PUT')

        <div>
            <label for="documento">Documento</label><br>
            <input id="documento" type="text" name="documento" value="{{ old('documento', $aprendiz->documento) }}" required>
        </div><br>

        <div>
            <label for="nombre">Nombre completo</label><br>
            <input id="nombre" type="text" name="nombre" value="{{ old('nombre', $aprendiz->nombre) }}" required>
        </div><br>

        <div>
            <label for="correo">Correo electrónico</label><br>
            <input id="correo" type="email" name="correo" value="{{ old('correo', $aprendiz->correo) }}" required>
        </div><br>

        <div>
            <label for="ficha">Ficha</label><br>
            <input id="ficha" type="text" name="ficha" value="{{ old('ficha', $aprendiz->ficha) }}" required>
        </div><br>

        <div>
            <label for="estado">Estado</label><br>
            <select id="estado" name="estado" required>
                <option value="Activo" {{ old('estado', $aprendiz->estado) === 'Activo' ? 'selected' : '' }}>Activo</option>
                <option value="Inactivo" {{ old('estado', $aprendiz->estado) === 'Inactivo' ? 'selected' : '' }}>Inactivo</option>
            </select>
        </div><br>

        <button type="submit">Actualizar</button>
    </form>
</body>
</html>