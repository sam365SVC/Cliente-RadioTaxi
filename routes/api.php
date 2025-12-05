<?php

use App\Http\Controllers\ClienteController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/cliente', [ClienteController::class, 'index']);
Route::post('/cliente', [ClienteController::class, 'create']);
Route::delete('/cliente/{id}', [ClienteController::class, 'destroy']);
Route::get('/cliente/{id}', [ClienteController::class, 'show'])
            ->where('id','[0-9]{1,5}');
Route::put('/cliente/{id}', [ClienteController::class, 'update']);
Route::get('/cliente/usuario/{id}',[ClienteController::class,'findUsuario']);
Route::get("/cliente/{GEA}",[ClienteController::class,'findGEA'])
            ->where('GEA','^[A-Z]-[1-9]{1,3}$');

// Router exclusivo usuario
Route::get('/cliente/{id}/pagadoHasta',[ClienteController::class,'getPagadoHasta']);