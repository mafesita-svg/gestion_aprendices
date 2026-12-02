<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Iniciar sesión - Gestión de Aprendices</title>
</head>
<body>
    <h1>Iniciar sesión</h1>

    @if ($errors->any())
        <div>
            <p>{{ $errors->first() }}</p>
        </div>
    @endif

    <form method="POST" action="{{ route('login.attempt') }}">
        @csrf

        <div>
            <label for="email">Correo electrónico</label><br>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
        </div>

        <br>

        <div>
            <label for="password">Contraseña</label><br>
            <input id="password" type="password" name="password" required>
        </div>

        <br>

        <div>
            <label>
                <input type="checkbox" name="remember"> Recordar sesión
            </label>
        </div>

        <br>

        <button type="submit">Ingresar</button>
    </form>
</body>
</html>