<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Proforma extends Model
{
    protected $table = 'proformas';
    protected $primaryKey = 'ID_Proforma';

    protected $fillable = [
        'FK_ID_Cliente',
        'numProforma',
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
