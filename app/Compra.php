<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Compra extends Model
{
    protected $table = 'compras';
    protected $primaryKey = 'ID_Compra';

    protected $fillable = [
        'FK_ID_Producto',
        'FK_ID_BoletaCompra',
        'precio'
    ];
}
