<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Configuracion extends Model
{
    protected $table = 'configuraciones';
    protected $primaryKey = 'ID_Configuracion';

    protected $fillable = [
        'ultimaBoletaCompra',
        'ultimaBoletaVenta',
        'correo',
        'valorDolar'
    ];
}
