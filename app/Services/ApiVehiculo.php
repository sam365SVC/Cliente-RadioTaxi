<?php
namespace App\Services;

use GuzzleHttp\Exception\RequestException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ApiVehiculo{
    private string $url;
    private array $headers;

    public function __construct()
    {
        $this->url=config('services.users.url','http://localhost:8003/api/vehiculo');
        $this->headers=[
            'Accept' => 'application/json',
            'Authorization' => 'Bearer ' . env('API_USUARIO_KEY')
        ];
    }

    public function getPlaca(string $placa)
    {
        try{
            $res=Http::withHeaders($this->headers)
            ->get($this->url.'/'.$placa);

            $res->throw();

            return $res->json();
        }catch(RequestException $e){
            Log::error("Error al obtener placa: ".$e->getMessage());
            return null;
        }catch(\Throwable $e){
            Log::error('Error inesperado al obtener vehiculo'.$e->getMessage());
            return null;
        }
    }

}