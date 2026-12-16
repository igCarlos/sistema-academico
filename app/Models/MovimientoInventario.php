<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MovimientoInventario extends Model
{
    // Nombre de la tabla (no sigue la convención de pluralización en inglés)
    protected $table = 'movimientos_inventario';

    // Tipos de movimiento permitidos
    public const TIPOS = [
        'entrada' => 'Entrada',
        'salida' => 'Salida',
        'ajuste' => 'Ajuste',
    ];

    // Definir los atributos que se pueden asignar masivamente
    protected $fillable = [
        'producto_id',
        'user_id',
        'tipo',
        'cantidad',
        'stock_anterior',
        'stock_nuevo',
        'motivo',
    ];

    // Definir los tipos de datos para los atributos del modelo
    protected $casts = [
        'cantidad' => 'integer',
        'stock_anterior' => 'integer',
        'stock_nuevo' => 'integer',
    ];

    // Relacion de muchos a uno con la tabla 'productos'
    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class);
    }

    // Usuario que registró el movimiento
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Diferencia de stock que produjo el movimiento (+ entra, - sale)
    public function getDiferenciaAttribute(): int
    {
        return $this->stock_nuevo - $this->stock_anterior;
    }

    // Clase de color de AdminLTE según el tipo
    public function getColorAttribute(): string
    {
        return match ($this->tipo) {
            'entrada' => 'success',
            'salida' => 'danger',
            default => 'warning',
        };
    }
}
