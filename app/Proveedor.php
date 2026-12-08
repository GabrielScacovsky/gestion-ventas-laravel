<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Proveedor extends Model
{
    protected $table = 'proveedores';
    protected $primaryKey = 'ID_Proveedor';

    protected $fillable = [
        'nombre',
        'cuit_cuil',
        'telefono',
        'domicilio',
        'localidad',
        'correo',
        'condicionIVA',
        'descuentoReal',
        'descuento',
        'observaciones'
    ];
}
