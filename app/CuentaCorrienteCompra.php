<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class CuentaCorrienteCompra extends Model
{
    protected $table = 'cuentaCorrienteCompra';
    protected $primaryKey = 'ID_CuentaCorrienteCompra';

    protected $fillable = [
        'FK_ID_Proveedor',
        'numBoletaCompra',
        'numBoletaCompraFisica',
        'numFactura',
        'fecha',
        'aporte',
        'deuda',
        'descripcion'
    ];
}
