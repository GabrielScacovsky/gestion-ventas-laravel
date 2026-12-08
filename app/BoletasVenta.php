<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class BoletasVenta extends Model
{
    protected $table = 'boletasVenta';
    protected $primaryKey = 'ID_BoletaVenta';

    protected $fillable = [
        'FK_ID_Cliente',
        'numBoletaVenta',
        'numPresupuestoVenta',
        'numFactura',
        'fecha',
        'operario',
        'porcentajeIVA',
        'adelanto',
        'descuento',
        'resto',
        'total'
    ];
}
