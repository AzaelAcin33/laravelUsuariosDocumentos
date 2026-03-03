<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuarios y Documentos</title>

    <!-- Lo que hago aqui es usar DataTables para el estilo css -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
</head>
<body>

    <a href="{{ route('users.create') }}"><button>Crear User</button></a>
    <br><br>

    <table id="usuariosTable" class="display">
        <thead>
            <tr>
                <th>Persona</th>
                <th>Nombre de Usuario</th>
                <th>Funciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $user)
                <tr>
                    <td>{{ $user->nombre }} {{ $user->apellidos }}</td>
                    <td>{{ $user->nombre_usuario }}</td>
                    <td>
                        <a href="{{ route('documents.index', ['user' => $user->id]) }}"><button>Ver Documentos</button></a>
                        <a href="{{ route('users.edit', ['user' => $user->id]) }}"><button>Editar Usuario</button></a>
                        <form action="{{ route('users.destroy', ['user' => $user->id]) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button>Eliminar Usuario</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <!-- Scripts de DataTables -->

    <!-- Jquery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- DataTables JS (Para añadir búsqueda y paginación) -->
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

    <!-- Mi script personalizado para inicializar DataTables (Evitar errores de rutas) -->
    <script src="{{ asset('js/usuariosDocumentos.js') }}"></script>

</body>
</html>