<?php

namespace App\Http\Controllers;

use App\Services\AutorizacionService;
use App\Services\ServicioService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class AutorizacionController extends Controller
{
    // Inyectamos ambos servicios
    public function __construct(
        protected AutorizacionService $autorizacionService,
        protected ServicioService $servicioService
    ) {}

    public function index(): View
    {
        $autorizaciones = $this->autorizacionService->getAll();
        $servicios = $this->servicioService->getAll(); // Traemos los servicios
        return view('autorizaciones.index', compact('autorizaciones', 'servicios'));
    }

    public function create(): View
    {
        // Necesitamos los servicios para el select del formulario
        $servicios = $this->servicioService->getAll();
        return view('autorizaciones.create', compact('servicios'));
    }

    public function store(Request $request): RedirectResponse
    {
        // Validamos para que no se reinicie el form por campos vacíos
        $request->validate([
            'nombreAfiliado' => 'required',
            'documentoAfiliado' => 'required',
            'servicioAutorizado' => 'required',
        ]);

        $payload = [
            'nombreAfiliado'     => $request->nombreAfiliado,
            'documentoAfiliado'  => $request->documentoAfiliado,
            'servicioAutorizado' => (int)$request->servicioAutorizado,
            'estadoAutorizacion' => (bool)$request->estadoAutorizacion,
        ];

        // Llamamos al método 'create' del service que acabamos de poner
        $result = $this->autorizacionService->create($payload);

        if ($result['success']) {
            return redirect()->route('autorizaciones.index')->with('success', 'Autorización guardada.');
        }

        return back()->withInput()->with('error', 'Error API: ' . ($result['message'] ?? 'Desconocido'));
    }

    public function edit(int $id): View
    {
        $autorizacion = $this->autorizacionService->getById($id);
        $servicios = $this->servicioService->getAll();

        if (!$autorizacion) {
            abort(404);
        }

        return view('autorizaciones.edit', compact('autorizacion', 'servicios'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $payload = [
            'id'                 => $id,
            'nombreAfiliado'     => $request->nombreAfiliado,
            'documentoAfiliado'  => $request->documentoAfiliado,
            'servicioAutorizado' => (int)$request->servicioAutorizado,
            'estadoAutorizacion' => (bool)$request->estadoAutorizacion,
        ];

        $result = $this->autorizacionService->update($id, $payload);

        return $result['success']
            ? redirect()->route('autorizaciones.index')->with('success', 'Actualizada.')
            : back()->with('error', 'Error al actualizar.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $this->autorizacionService->delete($id);
        return redirect()->route('autorizaciones.index')->with('success', 'Eliminada.');
    }
}