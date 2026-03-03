<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Documento</title>
</head>
<body>
    <form action="{{ route('documents.update', ['user' => $user->id, 'document' => $document->id]) }}" method="POST">
        @csrf
        @method('PUT')
        <label>Tipo:</label>
        <input type="text" id="tipo" name="tipo" value="{{ $document->tipo }}">
        
        <br><br>

        <label>Estado:</label>
        <input type="text" id="estado" name="estado" value="{{ $document->estado }}">

        <br><br>

        <button type="submit">Actualizar Documento</button>
    </form>

    <br><br>

    <a href="{{ route('documents.index', $user->id) }}"><button>Volver</button></a>
</body>
</html>