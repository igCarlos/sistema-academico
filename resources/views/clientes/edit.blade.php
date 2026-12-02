@extends('adminlte::page')

@section('title', 'Editar Cliente')

@section('content_header')
    <h1>Editar Cliente</h1>
@stop

@section('content')

    <div class="card">
        <div class="card-body">

            <form action="{{ route('clientes.update', $cliente) }}"
                  method="POST">

                @csrf
                @method('PUT')

                <div class="row">
                    <div class="form-group col-md-4">
                        <label for="documento">Cédula / DNI</label>

                        <input type="text"
                               name="documento"
                               id="documento"
                               inputmode="numeric"
                               pattern="[0-9]{8,10}"
                               maxlength="10"
                               title="Ingrese solo números (8 a 10 dígitos)"
                               class="form-control"
                               value="{{ old('documento', $cliente->documento) }}"
                               required>

                        @error('documento')
                            <small class="text-danger">
                                {{ $message }}
                            </small>
                        @enderror
                    </div>

                    <div class="form-group col-md-4">
                        <label for="nombre">Nombre</label>

                        <input type="text"
                               name="nombre"
                               id="nombre"
                               class="form-control"
                               value="{{ old('nombre', $cliente->nombre) }}"
                               required>

                        @error('nombre')
                            <small class="text-danger">
                                {{ $message }}
                            </small>
                        @enderror
                    </div>

                    <div class="form-group col-md-4">
                        <label for="apellido">Apellido</label>

                        <input type="text"
                               name="apellido"
                               id="apellido"
                               class="form-control"
                               value="{{ old('apellido', $cliente->apellido) }}"
                               required>

                        @error('apellido')
                            <small class="text-danger">
                                {{ $message }}
                            </small>
                        @enderror
                    </div>
                </div>

                <div class="row">
                    <div class="form-group col-md-6">
                        <label for="email">Correo electrónico</label>

                        <input type="email"
                               name="email"
                               id="email"
                               class="form-control"
                               value="{{ old('email', $cliente->email) }}">

                        @error('email')
                            <small class="text-danger">
                                {{ $message }}
                            </small>
                        @enderror
                    </div>

                    <div class="form-group col-md-6">
                        <label for="telefono">Teléfono</label>

                        <input type="text"
                               name="telefono"
                               id="telefono"
                               class="form-control"
                               value="{{ old('telefono', $cliente->telefono) }}">

                        @error('telefono')
                            <small class="text-danger">
                                {{ $message }}
                            </small>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="direccion">Dirección</label>

                    <input type="text"
                           name="direccion"
                           id="direccion"
                           class="form-control"
                           value="{{ old('direccion', $cliente->direccion) }}">

                    @error('direccion')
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
                            {{ old('activo', $cliente->activo) == '1' ? 'selected' : '' }}>
                            Activo
                        </option>

                        <option value="0"
                            {{ old('activo', $cliente->activo) == '0' ? 'selected' : '' }}>
                            Inactivo
                        </option>
                    </select>
                </div>

                <button type="submit" class="btn btn-warning">
                    Actualizar
                </button>

                <a href="{{ route('clientes.index') }}"
                   class="btn btn-secondary">
                    Cancelar
                </a>

            </form>

        </div>
    </div>

@stop
