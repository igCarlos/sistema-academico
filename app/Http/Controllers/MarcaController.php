<?php

namespace App\Http\Controllers;

use App\Models\Marca;
use Illuminate\Http\Request;

class MarcaController extends Controller
{
    public function index()
    {
        $marcas = Marca::latest()->get();

        return view('marcas.index', compact('marcas'));
    }

    public function create()
    {
        return view('marcas.create');
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:100',
            'descripcion' => 'nullable|string|max:1000',
            'activo' => 'required|boolean',
        ]);

        $marca = Marca::create($datos);

        // Creación rápida desde el formulario de productos (petición AJAX)
        if ($request->expectsJson()) {
            return response()->json([
                'id' => $marca->id,
                'nombre' => $marca->nombre,
                'mensaje' => 'Marca registrada correctamente.',
            ], 201);
        }

        return redirect()->route('marcas.index')
            ->with('success', 'Marca registrada correctamente.');
    }

    public function show(Marca $marca)
    {
        return view('marcas.show', compact('marca'));
    }

    public function edit(Marca $marca)
    {
        return view('marcas.edit', compact('marca'));
    }

    public function update(Request $request, Marca $marca)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:100',
            'descripcion' => 'nullable|string|max:1000',
            'activo' => 'required|boolean',
        ]);

        $marca->update($datos);

        return redirect()->route('marcas.index')
            ->with('success', 'Marca actualizada correctamente.');
    }

    public function destroy(Marca $marca)
    {
        $marca->delete();

        return redirect()->route('marcas.index')
            ->with('success', 'Marca eliminada correctamente.');
    }
}