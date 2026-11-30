<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Venta extends Model
{
    protected $table = 'ventas';
    protected $primaryKey = 'ID_Venta';

    protected $fillable = [
        'FK_ID_Producto',
        'FK_ID_BoletaVenta',
        'medidas',
        'ancho',
        'm2',
        'precio',
        'precioOriginal',
        'tipoLista',
        'tipoIVA',
        'descuento'
    ];
}
