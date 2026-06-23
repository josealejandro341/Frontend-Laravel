<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Editar Servicio</title>
</head>
<body class="container mt-5">
    <h2>Editar Servicio Médicos</h2>

    <form action="{{ route('servicios.update', $servicio['id']) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Código</label>
            <input type="text" name="codigo" class="form-control" value="{{ $servicio['codigo'] }}" required>
        </div>

        <div class="mb-3">
            <label>Nombre</label>
            <input type="text" name="nombre" class="form-control" value="{{ $servicio['nombre'] }}" required>
        </div>

        <div class="mb-3">
            <label>Precio</label>
            <input type="number" step="0.01" name="precio" class="form-control" value="{{ $servicio['precio'] }}" required>
        </div>

        <div class="mb-3">
            <label>Estado</label>
            <select name="estado" class="form-control">
                <option value="1" {{ $servicio['estado'] == 1 ? 'selected' : '' }}>Activo</option>
                <option value="0" {{ $servicio['estado'] == 0 ? 'selected' : '' }}>Inactivo</option>
            </select>
        </div>

        <div class="mb-3">
            <label>¿Requiere Autorización?</label>
            <select name="requiereAutorizacion" class="form-control">
                <option value="1" {{ $servicio['requiereAutorizacion'] == 1 ? 'selected' : '' }}>Sí</option>
                <option value="0" {{ $servicio['requiereAutorizacion'] == 0 ? 'selected' : '' }}>No</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Actualizar Cambios</button>
        <a href="{{ route('servicios.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</body>
</html>