<div class="container mt-4">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <h2>Autorizaciones</h2>
    @if(session('success'))
        <div class="alert alert-success mt-3">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger mt-3">
            {{ session('error') }}
        </div>
    @endif
    <a href="{{ route('autorizaciones.create') }}" class="btn btn-primary mb-3">Nueva Autorización</a>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Afiliado</th>
                <th>Servicio (ID)</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($autorizaciones as $a)
            <tr>
                <td>{{ $a['nombreAfiliado'] }}</td>
                <!-- Busca donde está el <td>{{ $a['servicioAutorizado'] }}</td> y cámbialo por esto: -->
                <td>
                    @php
                        // Buscamos el servicio que coincida con el ID de la autorización
                        $nomServicio = "No encontrado";
                        foreach($servicios as $s) {
                            if($s['id'] == $a['servicioAutorizado']) {
                                $nomServicio = $s['nombre'];
                                break;
                            }
                        }
                    @endphp
                    {{ $nomServicio }} ({{ $a['servicioAutorizado'] }})
                </td>
                <td>{{ $a['estadoAutorizacion'] ? 'Aprobado' : 'Pendiente' }}</td>
                <td>
                    <a href="{{ route('autorizaciones.edit', $a['id']) }}" class="btn btn-sm btn-warning">Editar</a>
                    <form action="{{ route('autorizaciones.destroy', $a['id']) }}" method="POST" class="d-inline">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-danger">Eliminar</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>