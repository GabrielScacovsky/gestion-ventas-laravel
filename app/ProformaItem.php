<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ProformaItem extends Model
{
    protected $table = 'proformaItems';
    protected $primaryKey = 'ID_ProformaItem';

    protected $fillable = [
        'FK_ID_Producto',
        'FK_ID_Proforma',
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
