<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>CRUD Servicios</title>
</head>
<body class="container mt-5">
    <h2>Lista de Servicios Médicos</h2>
    <a href="{{ route('servicios.create') }}" class="btn btn-primary mb-3">Nuevo Servicio</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Código</th>
                <th>Nombre</th>
                <th>Precio</th>
                <th>Estado</th>
                <th>Autorización</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($servicios as $s)
            <tr>
                <td>{{ $s['codigo'] }}</td>
                <td>{{ $s['nombre'] }}</td>
                <td>${{ $s['precio'] }}</td>
                <td>{{ $s['estado'] ? 'Activo' : 'Inactivo' }}</td>
                <td>{{ $s['requiereAutorizacion'] ? 'Sí' : 'No' }}</td>
                <td>
                    <a href="{{ route('servicios.edit', $s['id']) }}" class="btn btn-warning btn-sm">Editar</a>
                    <form action="{{ route('servicios.destroy', $s['id']) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger btn-sm">Eliminar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>