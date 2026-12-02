<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registrar Aprendiz</title>
</head>
<body>
    <h1>Registrar Aprendiz</h1>
    <p><a href="{{ route('aprendices.index') }}">Volver al listado</a></p>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('aprendices.store') }}">
        @csrf

        <div>
            <label for="documento">Documento</label><br>
            <input id="documento" type="text" name="documento" value="{{ old('documento') }}" required>
        </div><br>

        <div>
            <label for="nombre">Nombre completo</label><br>
            <input id="nombre" type="text" name="nombre" value="{{ old('nombre') }}" required>
        </div><br>

        <div>
            <label for="correo">Correo electrónico</label><br>
            <input id="correo" type="email" name="correo" value="{{ old('correo') }}" required>
        </div><br>

        <div>
            <label for="ficha">Ficha</label><br>
            <input id="ficha" type="text" name="ficha" value="{{ old('ficha') }}" required>
        </div><br>

        <div>
            <label for="estado">Estado</label><br>
            <select id="estado" name="estado" required>
                <option value="Activo" {{ old('estado', 'Activo') === 'Activo' ? 'selected' : '' }}>Activo</option>
                <option value="Inactivo" {{ old('estado') === 'Inactivo' ? 'selected' : '' }}>Inactivo</option>
            </select>
        </div><br>

        <button type="submit">Guardar</button>
    </form>
</body>
</html>