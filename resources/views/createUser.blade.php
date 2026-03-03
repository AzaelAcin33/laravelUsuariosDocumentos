<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Usuario</title>
</head>
<body>
    <form action="{{ route('users.store') }}" method="POST">
        @csrf
        <label>Nombre:</label>
        <input type="text" id="nombre" name="nombre" required>
        
        <br><br>

        <label>Apellidos:</label>
        <input type="text" id="apellidos" name="apellidos" required>
        
        <br><br>

        <label>Nombre de Usuario:</label>
        <input type="text" id="nombre_usuario" name="nombre_usuario" required>
        
        <br><br>

        <button type="submit">Crear Usuario</button>
    </form>

    <br><br>

    <a href="{{ route('users.index') }}"><button>Volver</button></a>
</body>
</html>