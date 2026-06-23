<div class="container mt-4">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <h2>Editar Autorización #{{ $autorizacion['id'] }}</h2>
    @if(session('error'))
    <div class="alert alert-danger">
        <strong>Error de la API:</strong> {{ session('error') }}
    </div>
    @endif
    
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form action="{{ route('autorizaciones.update', $autorizacion['id']) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nombre del Afiliado</label>
            <input type="text" name="nombreAfiliado" class="form-control" value="{{ $autorizacion['nombreAfiliado'] }}" required>
        </div>

        <div class="mb-3">
            <label>Documento</label>
            <input type="text" name="documentoAfiliado" class="form-control" value="{{ $autorizacion['documentoAfiliado'] }}" required>
        </div>
        
        <div class="mb-3">
            <label>Servicio Autorizado</label>
            <select name="servicioAutorizado" class="form-control">
                @foreach($servicios as $s)
                    <option value="{{ $s['id'] }}" {{ $autorizacion['servicioAutorizado'] == $s['id'] ? 'selected' : '' }}>
                        {{ $s['nombre'] }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Estado</label>
            <select name="estadoAutorizacion" class="form-control">
                <option value="0" {{ !$autorizacion['estadoAutorizacion'] ? 'selected' : '' }}>Pendiente</option>
                <option value="1" {{ $autorizacion['estadoAutorizacion'] ? 'selected' : '' }}>Aprobado</option>
            </select>
        </div>
        
        <button type="submit" class="btn btn-primary">Actualizar</button>
        <a href="{{ route('autorizaciones.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>