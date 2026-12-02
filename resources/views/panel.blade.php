<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel principal - Gestión de Aprendices</title>
</head>
<body>
    <h1>Bienvenido al panel</h1>
    <p>Sesión iniciada como: <strong>{{ auth()->user()->name }}</strong> ({{ auth()->user()->email }})</p>

    <p><a href="{{ route('aprendices.index') }}">Ir a Gestión de Aprendices (CRUD)</a></p>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit">Cerrar sesión</button>
    </form>
</body>
</html>