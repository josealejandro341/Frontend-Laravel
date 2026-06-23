<?php

namespace App\Services;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Support\Facades\Log; // CORREGIDO: Doble 'l' en Illuminate

class ServicioService
{
    protected Client $httpClient; // CORREGIDO: 'Client' con C mayúscula
    protected string $baseUrl;

    public function __construct()
    {
        // CORREGIDO: Se eliminó el espacio después de 5216
        $this->baseUrl = rtrim(env('API_BASE_URL', 'http://localhost:5216'), '/');

        $this->httpClient = new Client([
            'base_uri' => $this->baseUrl,
            'timeout' => 10,
            'verify' => false,
            'headers' => [
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ],
        ]);
    }

    public function getAll(): array
    {
        try {
            $response = $this->httpClient->get('/Servicios'); // RUTA CORRECTA
            return json_decode($response->getBody()->getContents(), true) ?? [];
        } catch (RequestException $e) {
            Log::error('Error fetching servicios: ' . $e->getMessage());
            return [];
        }
    }

    public function getById(int $id): ?array
    {
        // En lugar de llamar a la API por ID (que no existe), traemos todos
        $todos = $this->getAll();
        
        // Buscamos el que coincida con el ID
        foreach ($todos as $servicio) {
            if ($servicio['id'] == $id) {
                return $servicio;
            }
        }

        return null; 
    }

    public function create(array $data): array
    {
        try {
            $response = $this->httpClient->post('/Servicios', [ // RUTA CORRECTA
                'json' => $data,
            ]);
            return [
                'success' => true,
                'data' => json_decode($response->getBody()->getContents(), true),
                'status' => $response->getStatusCode(),
            ];
        } catch (RequestException $e) {
            $body = $e->hasResponse() ? $e->getResponse()->getBody()->getContents() : $e->getMessage();
            Log::error('ServicioService::create - ' . $body);
            return [
                'success' => false,
                'message' => $this->parseError($body),
                'status'  => $e->hasResponse() ? $e->getResponse()->getStatusCode() : 500,
            ];
        }
    }

    public function update(int $id, array $data): array
    {
        try {
            // SEGÚN SWAGGER: Es PATCH y no lleva el /{id} al final
            $response = $this->httpClient->patch('/Servicios', [
                'json' => $data, // El 'id' ya va dentro de $data que armamos en el controlador
            ]);
            return ['success' => true];
        } catch (RequestException $e) {
            // Si falla, registramos el error real en el log
            $body = $e->hasResponse() ? $e->getResponse()->getBody()->getContents() : $e->getMessage();
            \Log::error("Error en Update API: " . $body);
            return ['success' => false, 'message' => $body];
        }
    }

    public function delete(int $id): array
    {
        try {
            $response = $this->httpClient->delete("/Servicios/{$id}"); // RUTA CORRECTA
            return [
                'success' => true,
                'status' => $response->getStatusCode(),
            ];
        } catch (RequestException $e) {
            $body = $e->hasResponse() ? $e->getResponse()->getBody()->getContents() : $e->getMessage();
            Log::error("ServicioService::delete({$id}) - " . $body);
            return [
                'success' => false,
                'message' => $this->parseError($body),
                'status'  => $e->hasResponse() ? $e->getResponse()->getStatusCode() : 500,
             ];
         }
    }

    private function parseError(string $body): string
    {
        $decoded = json_decode($body, true);
        if (is_array($decoded)) {
            return $decoded['message'] ?? $decoded['title'] ?? $body;
        }
        return $body ?: 'Error de conexión con el servidor.';
    }
}