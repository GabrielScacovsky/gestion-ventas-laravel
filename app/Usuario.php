<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Usuario extends Model
{
    protected $table = 'usuarios';
    protected $primaryKey = 'ID_Usuario';

    protected $fillable = [
        'nombre',
        'clave',
        'seguridad'
    ];
}
