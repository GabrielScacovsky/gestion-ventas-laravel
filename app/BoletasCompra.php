<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class BoletasCompra extends Model
{
    protected $table = 'boletasCompra';
    protected $primaryKey = 'ID_BoletaCompra';

    protected $fillable = [
        'FK_ID_Proveedor',
        'numBoletaCompra',
        'numFactura',
        'fecha',
        'operario',
        'adelanto',
        'descuento',
        'resto',
        'total'
    ];

}
