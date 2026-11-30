<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PresupuestosVenta extends Model
{
    protected $table = 'presupuestosVenta';
    protected $primaryKey = 'ID_PresupuestoVenta';

    protected $fillable = [
        'FK_ID_Cliente',
        'numPresupuestoVenta',
        'fecha',
        'operario',
        'porcentajeIVA',
        'adelanto',
        'descuento',
        'resto',
        'total'
    ];
}
