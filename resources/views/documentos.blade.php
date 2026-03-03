<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Documentos</title>

    <!-- Lo que hago aqui es usar DataTables para el estilo css -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="{{ asset('css/iconos.css') }}">
</head>
<body>
    <h3>Documentos de {{ $user->nombre_usuario }}</h3>
    

    <a href="{{ route('documents.create', $user->id) }}"><button>Crear Documento</button></a>
    <br><br>

    <table id="documentosTable" class="display">
        <thead>
            <tr>
                <th>Tipo</th>
                <th>Estado</th>
                <th>Editar</th>
                <th>Eliminar</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($user->documents as $doc)
                <tr>
                    <td>{{ $doc->tipo }}</td>
                    <td>{{ $doc->estado }}</td>
                    <td class="acciones">
                        <a href="{{ route('documents.edit', [$user->id, $doc->id]) }}" class="icono editar">✏</a>
                    </td>
                    <td class="acciones">
                        <form action="{{ route('documents.destroy', [$user->id, $doc->id]) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="icono eliminar">🗑️</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <br>
    <a href="{{ route('users.index') }}"><button>Volver</button></a>
        
    <!-- Scripts de DataTables -->

    <!-- Jquery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- DataTables JS (Para añadir búsqueda y paginación) -->
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

    <!-- Mi script personalizado para inicializar DataTables (Evitar errores de rutas) -->
    <script src="{{ asset('js/usuariosDocumentos.js') }}"></script>
</body>
</html>