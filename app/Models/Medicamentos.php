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

    protected function casts(){
        return[
            'precio' => 'decimal:2',
            'receta' => 'boolean',
            'stock' => 'integer'
        ];
    }
}
