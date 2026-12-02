@extends('adminlte::page')

@section('title', 'Editar Marca')

@section('content_header')
    <h1>Editar Marca</h1>
@stop

@section('content')

    <div class="card">
        <div class="card-body">

            <form action="{{ route('marcas.update', $marca) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="nombre">Nombre</label>

                    <input type="text"
                           name="nombre"
                           id="nombre"
                           class="form-control"
                           value="{{ old('nombre', $marca->nombre) }}"
                           required>

                    @error('nombre')
                        <small class="text-danger">
                            {{ $message }}
                        </small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="descripcion">Descripción</label>

                    <textarea name="descripcion"
                              id="descripcion"
                              class="form-control">{{ old('descripcion', $marca->descripcion) }}</textarea>

                    @error('descripcion')
                        <small class="text-danger">
                            {{ $message }}
                        </small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="activo">Estado</label>

                    <select name="activo"
                            id="activo"
                            class="form-control"
                            required>

                        <option value="1"
                            {{ old('activo', $marca->activo) == '1' ? 'selected' : '' }}>
                            Activo
                        </option>

                        <option value="0"
                            {{ old('activo', $marca->activo) == '0' ? 'selected' : '' }}>
                            Inactivo
                        </option>
                    </select>
                </div>

                <button type="submit" class="btn btn-warning">
                    Actualizar
                </button>

                <a href="{{ route('marcas.index') }}"
                   class="btn btn-secondary">
                    Cancelar
                </a>

            </form>

        </div>
    </div>

@stop