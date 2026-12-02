@extends('adminlte::page')

@section('title', 'Detalle de Producto')

@section('content_header')
    <h1>Detalle de Producto</h1>
@stop

@section('content')

    <div class="card">
        <div class="card-body">

            <p><strong>ID:</strong> {{ $producto->id }}</p>
            <p><strong>Código:</strong> {{ $producto->codigo }}</p>
            <p><strong>Nombre:</strong> {{ $producto->nombre }}</p>
            <p><strong>Descripción:</strong> {{ $producto->descripcion }}</p>
            <p><strong>Categoría:</strong> {{ $producto->categoria->nombre }}</p>
            <p><strong>Marca:</strong> {{ $producto->marca->nombre }}</p>
            <p><strong>Precio:</strong> $ {{ number_format($producto->precio, 2) }}</p>
            <p><strong>Stock:</strong> {{ $producto->stock }}</p>

            <p>
                <strong>Estado:</strong>
                {{ $producto->activo ? 'Activo' : 'Inactivo' }}
            </p>

            <a href="{{ route('productos.edit', $producto) }}"
               class="btn btn-warning">
                Editar
            </a>

            <a href="{{ route('productos.index') }}"
               class="btn btn-secondary">
                Regresar
            </a>

        </div>
    </div>

@stop
