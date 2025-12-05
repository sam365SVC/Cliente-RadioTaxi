<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Log;

class ApiUsuario
{
    protected string $baseUrl;
    protected array $headers;

    public function __construct()
    {
        $this->baseUrl = config('services.users.url', 'http://localhost:8000/api/usuario');
        $this->headers = [
            'Accept' => 'application/json',
            'Authorization' => 'Bearer ' . env('API_USUARIO_KEY')
        ];
    }

    public function getUsuario(int $id)
    {
        try {
            $resp = Http::withHeaders($this->headers)
                ->get($this->baseUrl . '/' . $id);

            $resp->throw();

            return $resp->json();
        } catch (RequestException $e) {
            Log::error('Error al obtener usuario: ' . $e->getMessage());
            return null;
        } catch (\Throwable $e) {
            Log::error('Error inesperado al obtener usuario: ' . $e->getMessage());
            return null;
        }
    }
}
