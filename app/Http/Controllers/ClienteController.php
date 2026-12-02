<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ClienteController extends Controller
{
    public function index()
    {
        $clientes = Cliente::latest()->get();

        return view('clientes.index', compact('clientes'));
    }

    public function create()
    {
        return view('clientes.create');
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'documento' => 'required|digits_between:8,10|unique:clientes,documento',
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'email' => 'nullable|email|max:150|unique:clientes,email',
            'telefono' => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:255',
            'activo' => 'required|boolean',
        ], $this->mensajesDocumento());

        Cliente::create($datos);

        return redirect()->route('clientes.index')
            ->with('success', 'Cliente registrado correctamente.');
    }

    public function show(Cliente $cliente)
    {
        return view('clientes.show', compact('cliente'));
    }

    public function edit(Cliente $cliente)
    {
        return view('clientes.edit', compact('cliente'));
    }

    public function update(Request $request, Cliente $cliente)
    {
        $datos = $request->validate([
            'documento' => ['required', 'digits_between:8,10', Rule::unique('clientes', 'documento')->ignore($cliente->id)],
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'email' => ['nullable', 'email', 'max:150', Rule::unique('clientes', 'email')->ignore($cliente->id)],
            'telefono' => 'nullable|string|max:20',
            'direccion' => 'nullable|string|max:255',
            'activo' => 'required|boolean',
        ], $this->mensajesDocumento());

        $cliente->update($datos);

        return redirect()->route('clientes.index')
            ->with('success', 'Cliente actualizado correctamente.');
    }

    public function destroy(Cliente $cliente)
    {
        $cliente->delete();

        return redirect()->route('clientes.index')
            ->with('success', 'Cliente eliminado correctamente.');
    }

    private function mensajesDocumento(): array
    {
        return [
            'documento.required' => 'La cédula / DNI es obligatoria.',
            'documento.digits_between' => 'La cédula / DNI debe tener solo números, entre 8 y 10 dígitos.',
            'documento.unique' => 'Ya existe un cliente registrado con esa cédula / DNI.',
        ];
    }
}
