<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    // Definir los atributos que se pueden asignar masivamente
    protected $fillable = [
        'nombre',
        'descripcion',
        'activo',
    ];
}
