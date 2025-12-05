<?php

namespace App\Http\Controllers;


use App\Models\Cliente;
use App\Services\ApiUsuario;
use App\Services\ApiVehiculo;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ClienteController
{

    protected ApiUsuario $apiUsuario;
    protected ApiVehiculo $apiVehiculo;

    public function __construct(ApiUsuario $api_Usuario,ApiVehiculo $api_Vehiculo)
    {
        $this->apiUsuario = $api_Usuario;
        $this->apiVehiculo= $api_Vehiculo;
    }
    
    /**
     * Display a listing of the resource.
     */

    public function index()
    {
        $clientes = Cliente::all();
        return response()->json($clientes);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $validation = Validator::make($request->all(), [
            'GEA' => 'required|string|regex:/^[A-Z]-[0-9]{1,3}$/|max:5|unique:clientes,GEA',
            'Usuario_id' => 'required|integer|unique:clientes,Usuario_id',
            'Vehiculo_Placa'=>'string|max:9|unique:clientes,Vehiculo_Placa',
            'saldo' => 'nullable|numeric|min:0',
        ]);
        
        if ($validation->fails()) {
            return response()->json(['errors' => $validation->errors()], 400);
        }

        $res = $this->apiUsuario->getUsuario($request->input('Usuario_id'));

        if (! $res) {
            return response()->json(['error' => 'Usuario no encontrado en el servicio de usuarios'], 404);
        }
        $res2= $this->apiVehiculo->getPlaca($request->input('Vehiculo_Placa'));
        if(! $res2){
            return response()->json(['error'=>'No se encontro la placa del vehiculo']);
        }
        $pagadoHasta=Carbon::now()->addDays(7);
        $cliente=new Cliente([
            'GEA'=>$validation['GEA'],
            'Usuario_id'=>$validation['Usuario_id'],
            'Vehiculo_Placa'=>$validation['Vehiculo_Placa'],
            'saldo'=>$validation['saldo'],
            'pagadoHasta'=>$pagadoHasta->toDateString()
        ]);
        Cliente::create($cliente);
        return response()->json(['message' => 'Validacion exitosa, cliente creado con exito'], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $cliente=Cliente::find($id);
        if (!$cliente) {
            return response()->json(['error' => 'Cliente no encontrado'], 404);
        }
        return response()->json($cliente);
    }
    

    /**
     * Update the specified resource in storage.
     */
    public function update($id, Request $request)
    {
        $cliente = Cliente::find($id);
        if (!$cliente) {
            return response()->json(['error' => 'Cliente no encontrado'], 404);
        }

        $validation = Validator::make($request->all(), [
            'GEA' => 'sometimes|required|string|regex:/^[A-Z]-[0-9]{1,3}$/|max:5|unique:clientes,GEA,' . $id,
            'Usuario_id' => 'sometimes|required|integer|unique:clientes,Usuario_id,' . $id,
            'saldo' => 'nullable|numeric|min:0',
            'pagadoHasta' => 'nullable|date'
        ]);

        if ($validation->fails()) {
            return response()->json(['errors' => $validation->errors()], 400);
        }

        if ($request->has('Usuario_id')) {
            $res = $this->apiUsuario->getUsuario($request->input('Usuario_id'));
            if (! $res) {
                return response()->json(['error' => 'Usuario no encontrado en el servicio de usuarios'], 404);
            }
        }

        $cliente->update($request->all());
        return response()->json(['message' => 'Cliente actualizado exitosamente'], 200);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $id)
    {
        Cliente::destroy($id);
        return response()->json(['message' => 'Cliente eliminado exitosamente'], 200);
    }

    public function findUsuario(int $id)
    {
        $cliente=Cliente::where('Usuario_id',$id);
        if(!$cliente){
            return response()->json(['mensaje'=>'Usuario no encontrado'],404);
        }
        return response()->json($cliente);
    }
    public function findGEA(string $GEA)
    {
        if(strlen($GEA)>5){
            return response()->json([
                "mensaje"=>"GEA no puede tener mas de 5 letras"
            ],422);
        }
        $resp=Cliente::where("GEA",$GEA)->first();
        if(!$resp){
            return response()->json([
                "mensaje"=>"GEA no encontrado"
            ],404);
        }
        return response()->json($resp);
    }
    public function getPagadoHasta(int $id){
        $cliente=Cliente::find($id);
        if(!$cliente){
            return response()->json(['mensaje'=>'usuario  no encontrado'],404);
        }
        return response()->json(['pagadoHasta'=>$cliente->pagadoHasta]);
    }
}
