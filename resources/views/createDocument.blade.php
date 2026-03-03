<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Documento</title>
</head>
<body>
    <form action="{{ route('documents.store', ['user' => $user->id]) }}" method="POST">
        @csrf
        <label>Tipo:</label>
        <input type="text" id="tipo" name="tipo" required>
        
        <br><br>

        <label>Estado:</label>
        <input type="text" id="estado" name="estado" required>

        <br><br>
    
        <button type="submit">Crear Documento</button>
    </form>

    <br><br>

    <a href="{{ route('documents.index', $user->id) }}"><button>Volver</button></a>
</body>
</html>