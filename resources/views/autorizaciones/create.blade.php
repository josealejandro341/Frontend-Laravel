<div class="container mt-4">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <h2>Crear Autorización</h2>
    @if(session('error'))
    <div class="alert alert-danger">
        <strong>Error de la API:</strong> {{ session('error') }}
    </div>
    @endif
    <form action="{{ route('autorizaciones.store') }}" method="POST">
        @csrf
        <input type="text" name="nombreAfiliado" placeholder="Nombre Afiliado" class="form-control mb-2">
        <input type="text" name="documentoAfiliado" placeholder="Documento" class="form-control mb-2">
        
        <label>Servicio</label>
        <select name="servicioAutorizado" class="form-control mb-2">
            @foreach($servicios as $s)
                <option value="{{ $s['id'] }}">{{ $s['nombre'] }}</option>
            @endforeach
        </select>

        <label>Estado</label>
        <select name="estadoAutorizacion" class="form-control mb-2">
            <option value="0">Pendiente</option>
            <option value="1">Aprobado</option>
        </select>
        
        <button type="submit" class="btn btn-success">Guardar</button>
    </form>
</div>