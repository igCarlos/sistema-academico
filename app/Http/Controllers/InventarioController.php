<?php

namespace App\Http\Controllers;

use App\Models\MovimientoInventario;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class InventarioController extends Controller
{
    // Productos con stock igual o menor a este valor se consideran "stock bajo"
    public const STOCK_MINIMO = 5;

    public function index(Request $request)
    {
        $filtros = $request->validate([
            'buscar' => 'nullable|string|max:150',
            'estado' => ['nullable', Rule::in(['bajo', 'agotado'])],
        ]);

        // Existencias por producto
        $productos = Producto::with(['categoria', 'marca'])
            ->when($filtros['buscar'] ?? null, function ($query, $buscar) {
                $query->where(function ($q) use ($buscar) {
                    $q->where('codigo', 'like', "%{$buscar}%")
                        ->orWhere('nombre', 'like', "%{$buscar}%");
                });
            })
            ->when(($filtros['estado'] ?? null) === 'bajo', fn ($q) => $q->where('stock', '<=', self::STOCK_MINIMO))
            ->when(($filtros['estado'] ?? null) === 'agotado', fn ($q) => $q->where('stock', 0))
            ->orderBy('nombre')
            ->get();

        // Resumen general (sobre todos los productos, sin filtros)
        $resumen = [
            'productos' => Producto::count(),
            'unidades' => (int) Producto::sum('stock'),
            'valor' => (float) Producto::sum(DB::raw('stock * precio')),
            'stock_bajo' => Producto::where('stock', '<=', self::STOCK_MINIMO)->count(),
        ];

        // Últimos movimientos registrados
        $movimientos = MovimientoInventario::with(['producto', 'usuario'])
            ->latest()
            ->take(10)
            ->get();

        $stockMinimo = self::STOCK_MINIMO;

        return view('inventario.index', compact('productos', 'resumen', 'movimientos', 'stockMinimo', 'filtros'));
    }

    public function create(Request $request)
    {
        $productos = Producto::where('activo', true)->orderBy('nombre')->get();
        $tipos = MovimientoInventario::TIPOS;
        $productoSeleccionado = $request->integer('producto') ?: null;

        return view('inventario.create', compact('productos', 'tipos', 'productoSeleccionado'));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'producto_id' => 'required|exists:productos,id',
            'tipo' => ['required', Rule::in(array_keys(MovimientoInventario::TIPOS))],
            // En un ajuste la cantidad es el stock físico contado, por eso admite 0
            'cantidad' => $request->input('tipo') === 'ajuste'
                ? 'required|integer|min:0|max:1000000'
                : 'required|integer|min:1|max:1000000',
            'motivo' => 'nullable|string|max:255',
        ]);

        DB::transaction(function () use ($datos, $request) {
            // Bloquear el producto para evitar condiciones de carrera al actualizar el stock
            $producto = Producto::lockForUpdate()->findOrFail($datos['producto_id']);

            $stockAnterior = $producto->stock;

            $stockNuevo = match ($datos['tipo']) {
                'entrada' => $stockAnterior + $datos['cantidad'],
                'salida' => $stockAnterior - $datos['cantidad'],
                'ajuste' => $datos['cantidad'],
            };

            if ($stockNuevo < 0) {
                throw ValidationException::withMessages([
                    'cantidad' => "Stock insuficiente. Disponible: {$stockAnterior} unidades.",
                ]);
            }

            if ($datos['tipo'] === 'ajuste' && $stockNuevo === $stockAnterior) {
                throw ValidationException::withMessages([
                    'cantidad' => 'El stock contado es igual al stock actual; no hay nada que ajustar.',
                ]);
            }

            MovimientoInventario::create([
                'producto_id' => $producto->id,
                'user_id' => $request->user()->id,
                'tipo' => $datos['tipo'],
                'cantidad' => $datos['cantidad'],
                'stock_anterior' => $stockAnterior,
                'stock_nuevo' => $stockNuevo,
                'motivo' => $datos['motivo'] ?? null,
            ]);

            $producto->update(['stock' => $stockNuevo]);
        });

        return redirect()->route('inventario.index')
            ->with('success', 'Movimiento de inventario registrado correctamente.');
    }

    // Kardex: historial de movimientos de un producto
    public function show(Producto $producto)
    {
        $producto->load(['categoria', 'marca']);

        $movimientos = MovimientoInventario::with('usuario')
            ->where('producto_id', $producto->id)
            ->latest()
            ->paginate(15);

        return view('inventario.show', compact('producto', 'movimientos'));
    }
}
