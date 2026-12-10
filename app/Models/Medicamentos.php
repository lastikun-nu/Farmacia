<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Medicamentos extends Model
{
    protected $table = 'medicamentos';

    protected $fillable = [
        'nombre',
        'laboratorio',
        'precio',
        'receta',
        'stock'
    ];
}
