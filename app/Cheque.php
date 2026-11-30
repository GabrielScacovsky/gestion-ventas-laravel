<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Cheque extends Model
{
    protected $table = 'cheques';
    protected $primaryKey = 'ID_Cheque';

    protected $fillable = [
        'FK_ID_Cliente',
        'banco',
        'numCheque',
        'importe',
        'identificacionPropia',
        'observaciones',
        'fechaEntrada',
        'fechaCheque',
        'fechaSalida'
    ];

}
