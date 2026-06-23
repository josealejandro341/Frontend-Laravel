<?php

namespace App\Http\Controllers;

use App\Services\ServicioService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ServicioController extends Controller
{
    public function __construct(protected ServicioService $servicioService) {}

    public function index(): View
    {
        $servicios = $this->servicioService->getAll();
        return view('servicios.index', compact('servicios'));
    }

    public function create(): View
    {
        return view('servicios.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'codigo'               => 'required|string|max:10',
            'nombre'               => 'required|string|max:500',
            'precio'               => 'required|numeric|min:0',
            'estado'               => 'required|boolean',
            'requiereAutorizacion' => 'required|boolean',
        ]);

        $payload = [
            'codigo'               => $validated['codigo'],
            'nombre'               => $validated['nombre'],
            'precio'               => (float) $validated['precio'],
            'estado'               => (bool) $validated['estado'],
            'requiereAutorizacion' => (bool) $validated['requiereAutorizacion'],
        ];

        $result = $this->servicioService->create($payload);

        if ($result['success']) {
            return redirect()->route('servicios.index')
                ->with('success', 'Servicio creado correctamente.');
        }

        return back()->withInput()
            ->with('error', 'No se pudo crear el servicio: ' . ($result['message'] ?? 'Error desconocido'));
    }

    public function show(int $id): View
    {
        $servicio = $this->servicioService->getById($id);

        if (!$servicio) {
            abort(404, 'Servicio no encontrado.');
        }

        return view('servicios.show', compact('servicio'));
    }

    public function edit(int $id): View
    {
        $servicio = $this->servicioService->getById($id);

        if (!$servicio) {
            abort(404, 'Servicio no encontrado.');
        }

        return view('servicios.edit', compact('servicio'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'codigo'               => 'required|string|max:10',
            'nombre'               => 'required|string|max:500',
            'precio'               => 'required|numeric|min:0',
            'estado'               => 'required|boolean',
            'requiereAutorizacion' => 'required|boolean',
        ]);

        $payload = [
            'id'                   => $id,
            'codigo'               => $validated['codigo'],
            'nombre'               => $validated['nombre'],
            'precio'               => (float) $validated['precio'],
            'estado'               => (bool) $validated['estado'],
            'requiereAutorizacion' => (bool) $validated['requiereAutorizacion'],
        ];

        $result = $this->servicioService->update($id, $payload);

        if ($result['success']) {
            return redirect()->route('servicios.index')
                ->with('success', 'Servicio actualizado correctamente.');
        }

        return back()->withInput()
            ->with('error', 'No se pudo actualizar el servicio: ' . ($result['message'] ?? 'Error desconocido'));
    }

    public function destroy(int $id): RedirectResponse
    {
        $result = $this->servicioService->delete($id);

        if ($result['success']) {
            return redirect()->route('servicios.index')
                ->with('success', 'Servicio eliminado correctamente.');
        }

        return redirect()->route('servicios.index')
            ->with('error', 'No se pudo eliminar el servicio: ' . ($result['message'] ?? 'Error desconocido'));
    }
}
