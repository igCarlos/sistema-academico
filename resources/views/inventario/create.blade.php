@extends('adminlte::page')

@section('title', 'Registrar Movimiento')

@section('content_header')
    <h1>Registrar Movimiento de Inventario</h1>
@stop

@section('content')

    <div class="card">
        <div class="card-body">

            <form action="{{ route('inventario.store') }}" method="POST">

                @csrf

                <div class="form-group mb-3">
                    <label for="producto_id">Producto</label>

                    <select name="producto_id"
                            id="producto_id"
                            class="form-control"
                            required>

                        <option value="">Seleccione un producto</option>

                        @foreach($productos as $producto)
                            <option value="{{ $producto->id }}"
                                    data-stock="{{ $producto->stock }}"
                                {{ old('producto_id', $productoSeleccionado) == $producto->id ? 'selected' : '' }}>
                                {{ $producto->codigo }} - {{ $producto->nombre }} (stock: {{ $producto->stock }})
                            </option>
                        @endforeach
                    </select>

                    @error('producto_id')
                        <small class="text-danger">
                            {{ $message }}
                        </small>
                    @enderror
                </div>

                <div class="row">
                    <div class="form-group col-md-6 mb-3">
                        <label for="tipo">Tipo de movimiento</label>

                        <select name="tipo"
                                id="tipo"
                                class="form-control"
                                required>

                            @foreach($tipos as $valor => $etiqueta)
                                <option value="{{ $valor }}"
                                    {{ old('tipo', 'entrada') === $valor ? 'selected' : '' }}>
                                    {{ $etiqueta }}
                                </option>
                            @endforeach
                        </select>

                        <small class="text-muted" id="ayuda-tipo"></small>

                        @error('tipo')
                            <small class="text-danger d-block">
                                {{ $message }}
                            </small>
                        @enderror
                    </div>

                    <div class="form-group col-md-6 mb-3">
                        <label for="cantidad" id="label-cantidad">Cantidad</label>

                        <input type="number"
                               name="cantidad"
                               id="cantidad"
                               class="form-control"
                               step="1"
                               min="0"
                               value="{{ old('cantidad', 1) }}"
                               required>

                        <small class="text-muted" id="vista-previa"></small>

                        @error('cantidad')
                            <small class="text-danger d-block">
                                {{ $message }}
                            </small>
                        @enderror
                    </div>
                </div>

                <div class="form-group mb-3">
                    <label for="motivo">Motivo</label>

                    <input type="text"
                           name="motivo"
                           id="motivo"
                           class="form-control"
                           maxlength="255"
                           placeholder="Ej. Compra a proveedor, merma, conteo físico..."
                           value="{{ old('motivo') }}">

                    @error('motivo')
                        <small class="text-danger">
                            {{ $message }}
                        </small>
                    @enderror
                </div>

                <button type="submit" class="btn btn-success">
                    Guardar
                </button>

                <a href="{{ route('inventario.index') }}" class="btn btn-secondary">
                    Cancelar
                </a>

            </form>

        </div>
    </div>

@stop

@section('js')
    <script>
        (function () {
            const producto = document.getElementById('producto_id');
            const tipo = document.getElementById('tipo');
            const cantidad = document.getElementById('cantidad');
            const label = document.getElementById('label-cantidad');
            const ayuda = document.getElementById('ayuda-tipo');
            const vista = document.getElementById('vista-previa');

            const textos = {
                entrada: ['Cantidad a ingresar', 'Suma unidades al stock (compras, devoluciones).'],
                salida: ['Cantidad a retirar', 'Resta unidades del stock (mermas, consumo interno).'],
                ajuste: ['Stock físico contado', 'Reemplaza el stock por el conteo real.'],
            };

            function actualizar() {
                const [etiqueta, descripcion] = textos[tipo.value];
                label.textContent = etiqueta;
                ayuda.textContent = descripcion;
                cantidad.min = tipo.value === 'ajuste' ? 0 : 1;

                const opcion = producto.selectedOptions[0];
                if (!opcion || !opcion.value) {
                    vista.textContent = '';
                    return;
                }

                const actual = parseInt(opcion.dataset.stock, 10);
                const valor = parseInt(cantidad.value, 10) || 0;
                const nuevo = tipo.value === 'entrada' ? actual + valor
                    : tipo.value === 'salida' ? actual - valor
                    : valor;

                vista.textContent = `Stock actual: ${actual} → nuevo: ${nuevo}`;
                vista.className = nuevo < 0 ? 'text-danger' : 'text-muted';
            }

            [producto, tipo, cantidad].forEach(el => el.addEventListener('input', actualizar));
            actualizar();
        })();
    </script>
@stop
