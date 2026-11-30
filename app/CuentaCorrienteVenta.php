<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class CuentaCorrienteVenta extends Model
{
    protected $table = 'cuentaCorrienteVenta';
    protected $primaryKey = 'ID_CuentaCorrienteVenta';

    protected $fillable = [
        'FK_ID_Cliente',
        'numProforma',
        'numBoletaVenta',
        'numBoletaVentaFisica',
        'numFactura',
        'fecha',
        'aporte',
        'deuda',
        'descripcion'
    ];
}
