<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    protected $table = 'clientes';
    protected $primaryKey = 'ID_Cliente';

    protected $fillable = [
        'nombre',
        'cuit_cuil',
        'telefono',
        'domicilio',
        'localidad',
        'correo',
        'condicionIVA',
        'descuento',
        'observaciones'
    ];

}
