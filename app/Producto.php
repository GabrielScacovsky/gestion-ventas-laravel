<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $table = 'productos';
    protected $primaryKey = 'ID_Producto';

    protected $fillable = [
        'FK_ID_Proveedor',
        'nombre',
        'modelo',
        'tipoInsumo',
        'subcategoria1',
        'subcategoria2',
        'costo',
        'precio1',
        'precio2',
        'precio3',
        'descuento',
        'tipoMoneda',
        'descripcion'
    ];
}
