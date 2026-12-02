<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    // Definir los atributos que se pueden asignar masivamente
    protected $fillable = [
        'documento',
        'nombre',
        'apellido',
        'email',
        'telefono',
        'direccion',
        'activo',
    ];

    // Definir los tipos de datos para los atributos del modelo
    protected $casts = [
        'activo' => 'boolean',
    ];

    // Accesor para obtener el nombre completo del cliente
    public function getNombreCompletoAttribute(): string
    {
        return "{$this->nombre} {$this->apellido}";
    }
}
