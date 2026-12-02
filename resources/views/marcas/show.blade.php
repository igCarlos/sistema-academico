@extends('adminlte::page')

@section('title', 'Detalle de Marca')

@section('content_header')
    <h1>Detalle de Marca</h1>
@stop

@section('content')

    <div class="card">
        <div class="card-body">

            <p><strong>ID:</strong> {{ $marca->id }}</p>
            <p><strong>Nombre:</strong> {{ $marca->nombre }}</p>
            <p><strong>Descripción:</strong> {{ $marca->descripcion }}</p>

            <p>
                <strong>Estado:</strong>
                {{ $marca->activo ? 'Activo' : 'Inactivo' }}
            </p>

            <a href="{{ route('marcas.index') }}"
               class="btn btn-secondary">
                Regresar
            </a>

        </div>
    </div>

@stop