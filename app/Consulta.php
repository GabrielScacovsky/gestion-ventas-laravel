<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Consulta extends Model
{
    protected $table = 'consultas';
    protected $primaryKey = 'ID_Consulta';

    protected $fillable = [
        'FK_ID_Producto',
        'FK_ID_PresupuestoVenta',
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
