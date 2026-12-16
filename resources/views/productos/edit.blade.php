@extends('adminlte::page')

@section('title', 'Editar Producto')

@section('content_header')
    <h1>Editar Producto</h1>
@stop

@section('content')

    <div class="card">
        <div class="card-body">

            <form action="{{ route('productos.update', $producto) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="row">
                    <div class="form-group col-md-4">
                        <label for="codigo">Código</label>

                        <input type="text"
                               name="codigo"
                               id="codigo"
                               class="form-control"
                               value="{{ old('codigo', $producto->codigo) }}"
                               required>

                        @error('codigo')
                            <small class="text-danger">
                                {{ $message }}
                            </small>
                        @enderror
                    </div>

                    <div class="form-group col-md-8">
                        <label for="nombre">Nombre</label>

                        <input type="text"
                               name="nombre"
                               id="nombre"
                               class="form-control"
                               value="{{ old('nombre', $producto->nombre) }}"
                               required>

                        @error('nombre')
                            <small class="text-danger">
                                {{ $message }}
                            </small>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="descripcion">Descripción</label>

                    <textarea name="descripcion"
                              id="descripcion"
                              class="form-control">{{ old('descripcion', $producto->descripcion) }}</textarea>

                    @error('descripcion')
                        <small class="text-danger">
                            {{ $message }}
                        </small>
                    @enderror
                </div>

                <div class="row">
                    <div class="form-group col-md-6">
                        <label for="precio">Precio</label>

                        <input type="number"
                               name="precio"
                               id="precio"
                               class="form-control"
                               step="0.01"
                               min="0"
                               value="{{ old('precio', $producto->precio) }}"
                               required>

                        @error('precio')
                            <small class="text-danger">
                                {{ $message }}
                            </small>
                        @enderror
                    </div>

                    <div class="form-group col-md-6">
                        <label for="stock">Stock</label>

                        <input type="number"
                               name="stock"
                               id="stock"
                               class="form-control"
                               step="1"
                               min="0"
                               value="{{ old('stock', $producto->stock) }}"
                               required>

                        @error('stock')
                            <small class="text-danger">
                                {{ $message }}
                            </small>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="form-group col-md-6">
                        <label for="categoria_id">Categoría</label>

                        <div class="input-group">
                            <select name="categoria_id"
                                    id="categoria_id"
                                    class="form-control"
                                    required>

                                <option value="">Seleccione una categoría</option>

                                @foreach($categorias as $categoria)
                                    <option value="{{ $categoria->id }}"
                                        {{ old('categoria_id', $producto->categoria_id) == $categoria->id ? 'selected' : '' }}>
                                        {{ $categoria->nombre }}
                                    </option>
                                @endforeach
                            </select>

                            <button type="button"
                                    class="btn btn-outline-primary"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalCategoria"
                                    title="Nueva categoría">
                                <i class="bi bi-plus-lg"></i>
                            </button>
                        </div>

                        @error('categoria_id')
                            <small class="text-danger">
                                {{ $message }}
                            </small>
                        @enderror
                    </div>

                    <div class="form-group col-md-6">
                        <label for="marca_id">Marca</label>

                        <div class="input-group">
                            <select name="marca_id"
                                    id="marca_id"
                                    class="form-control"
                                    required>

                                <option value="">Seleccione una marca</option>

                                @foreach($marcas as $marca)
                                    <option value="{{ $marca->id }}"
                                        {{ old('marca_id', $producto->marca_id) == $marca->id ? 'selected' : '' }}>
                                        {{ $marca->nombre }}
                                    </option>
                                @endforeach
                            </select>

                            <button type="button"
                                    class="btn btn-outline-primary"
                                    data-bs-toggle="modal"
                                    data-bs-target="#modalMarca"
                                    title="Nueva marca">
                                <i class="bi bi-plus-lg"></i>
                            </button>
                        </div>

                        @error('marca_id')
                            <small class="text-danger">
                                {{ $message }}
                            </small>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="activo">Estado</label>

                    <select name="activo"
                            id="activo"
                            class="form-control"
                            required>

                        <option value="1"
                            {{ old('activo', $producto->activo) == '1' ? 'selected' : '' }}>
                            Activo
                        </option>

                        <option value="0"
                            {{ old('activo', $producto->activo) == '0' ? 'selected' : '' }}>
                            Inactivo
                        </option>
                    </select>
                </div>

                <button type="submit" class="btn btn-warning">
                    Actualizar
                </button>

                <a href="{{ route('productos.index') }}"
                   class="btn btn-secondary">
                    Cancelar
                </a>

            </form>

        </div>
    </div>

    @include('productos.partials.modales-rapidos')

@stop
