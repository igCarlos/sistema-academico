<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Producto extends Model
{
    // Definir los atributos que se pueden asignar masivamente
    protected $fillable = [
        'codigo',
        'nombre',
        'descripcion',
        'precio',
        'stock',
        'categoria_id',
        'marca_id',
        'activo',
    ];

    // Definir los tipos de datos para los atributos del modelo
    protected $casts = [
        'precio' => 'decimal:2',
        'stock' => 'integer',
        'activo' => 'boolean',
    ];


    // Relacion de muchos a uno con la tabla 'categorias'
    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

    // Relacion de muchos a uno con la tabla 'marcas'
    public function marca(): BelongsTo
    {
        return $this->belongsTo(Marca::class);
    }
}
