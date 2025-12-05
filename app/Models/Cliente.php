<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    protected $table = 'clientes';

    protected $fillable = [
        'GEA',
        'Usuario_id',
        'Vehiculo_Placa',
        'saldo',
        'pagadoHasta',
    ];
    protected $casts = [
        'Usuario_id'=>"integer"
    ];  
}
