<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Usuario</title>
</head>
<body>
    <form action="{{ route('users.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')
        <label>Nombre:</label>
        <input type="text" id="nombre" name="nombre" value="{{ $user->nombre }}">
        
        <br><br>

        <label>Apellidos:</label>
        <input type="text" id="apellidos" name="apellidos" value="{{ $user->apellidos }}">
        
        <br><br>

        <label>Nombre de Usuario:</label>
        <input type="text" id="nombre_usuario" name="nombre_usuario" value="{{ $user->nombre_usuario }}">
        
        <br><br>

        <button type="submit">Actualizar Usuario</button>
    </form>

    <br><br>

    <a href="{{ route('users.index') }}"><button>Volver</button></a>
</body>
</html>