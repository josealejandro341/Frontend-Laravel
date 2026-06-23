<?php

namespace App\Services;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;
use Illuminate\Support\Facades\Log;

class AutorizacionService
{
    protected Client $httpClient;
    protected string $baseUrl;

    public function __construct()
    {
        $this->baseUrl = rtrim(env('API_BASE_URL', 'http://localhost:5216'), '/');
        $this->httpClient = new Client([
            'base_uri' => $this->baseUrl,
            'timeout'  => 10,
            'verify'   => false,
            'headers'  => [
                'Content-Type' => 'application/json',
                'Accept'       => 'application/json',
            ],
        ]);
    }

    // LISTAR TODOS
    public function getAll(): array
    {
        try {
            $response = $this->httpClient->get('/Autorizaciones');
            return json_decode($response->getBody()->getContents(), true) ?? [];
        } catch (RequestException $e) {
            Log::error('Error getAll Autorizaciones: ' . $e->getMessage());
            return [];
        }
    }

    // BUSCAR UNO (Filtro manual porque la API no tiene GET /{id})
    public function getById(int $id): ?array
    {
        $todos = $this->getAll();
        foreach ($todos as $a) {
            if ($a['id'] == $id) return $a;
        }
        return null;
    }

    // GUARDAR NUEVA AUTORIZACIÓN (El que nos faltaba)
    public function create(array $data): array
    {
        try {
            $response = $this->httpClient->post('/Autorizaciones', [
                'json' => $data,
            ]);
            return [
                'success' => true,
                'status'  => $response->getStatusCode()
            ];
        } catch (RequestException $e) {
            $body = $e->hasResponse() ? $e->getResponse()->getBody()->getContents() : $e->getMessage();
            Log::error('Error create Autorizacion: ' . $body);
            return [
                'success' => false,
                'message' => $body
            ];
        }
    }

    // ACTUALIZAR (Usando PATCH como en Servicios)
    // Añadimos el "int $id" al principio para que coincida con lo que manda el controlador
    public function update(int $id, array $data): array
    {
        try {
            // Según el Swagger y el controlador de C#, es PATCH y no lleva el ID en la URL
            $response = $this->httpClient->patch('/Autorizaciones', [
                'json' => $data, // El ID ya va dentro del array $data
            ]);

            return ['success' => true];
        } catch (RequestException $e) {
            $body = $e->hasResponse() ? $e->getResponse()->getBody()->getContents() : $e->getMessage();
            return [
                'success' => false,
                'message' => $body
            ];
        }
    }

    // ELIMINAR
    public function delete(int $id): array
    {
        try {
            $this->httpClient->delete("/Autorizaciones/{$id}");
            return ['success' => true];
        } catch (RequestException $e) {
            return ['success' => false, 'message' => $e->getMessage()];
        }
    }
}