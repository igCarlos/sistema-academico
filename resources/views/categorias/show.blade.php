@extends('adminlte::page')

@section('title', 'Detalle de Categoría')

@section('content_header')
    <h1>Detalle de Categoría</h1>
@stop

@section('content')

    <div class="card">
        <div class="card-body">

            <p><strong>ID:</strong> {{ $categoria->id }}</p>
            <p><strong>Nombre:</strong> {{ $categoria->nombre }}</p>
            <p><strong>Descripción:</strong> {{ $categoria->descripcion }}</p>

            <p>
                <strong>Estado:</strong>
                {{ $categoria->activo ? 'Activo' : 'Inactivo' }}
            </p>

            <a href="{{ route('categorias.index') }}"
               class="btn btn-secondary">
                Regresar
            </a>

        </div>
    </div>

@stop