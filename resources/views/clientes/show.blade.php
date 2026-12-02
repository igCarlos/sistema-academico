@extends('adminlte::page')

@section('title', 'Detalle de Cliente')

@section('content_header')
    <h1>Detalle de Cliente</h1>
@stop

@section('content')

    <div class="card">
        <div class="card-body">

            <p><strong>ID:</strong> {{ $cliente->id }}</p>
            <p><strong>Cédula / DNI:</strong> {{ $cliente->documento }}</p>
            <p><strong>Nombre:</strong> {{ $cliente->nombre_completo }}</p>
            <p><strong>Correo:</strong> {{ $cliente->email }}</p>
            <p><strong>Teléfono:</strong> {{ $cliente->telefono }}</p>
            <p><strong>Dirección:</strong> {{ $cliente->direccion }}</p>

            <p>
                <strong>Estado:</strong>
                {{ $cliente->activo ? 'Activo' : 'Inactivo' }}
            </p>

            <a href="{{ route('clientes.edit', $cliente) }}"
               class="btn btn-warning">
                Editar
            </a>

            <a href="{{ route('clientes.index') }}"
               class="btn btn-secondary">
                Regresar
            </a>

        </div>
    </div>

@stop
