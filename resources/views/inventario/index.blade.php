@extends('adminlte::page')

@section('title', 'Inventario')

@section('content_header')
    <h1>Control de Inventario</h1>
@stop

@section('content')

    @include('partials.alertas')

    {{-- Resumen --}}
    <div class="row">
        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box">
                <span class="info-box-icon text-bg-primary shadow-sm"><i class="bi bi-box-seam"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Productos</span>
                    <span class="info-box-number">{{ $resumen['productos'] }}</span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box">
                <span class="info-box-icon text-bg-info shadow-sm"><i class="bi bi-stack"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Unidades en stock</span>
                    <span class="info-box-number">{{ number_format($resumen['unidades']) }}</span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box">
                <span class="info-box-icon text-bg-success shadow-sm"><i class="bi bi-cash-stack"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Valor del inventario</span>
                    <span class="info-box-number">$ {{ number_format($resumen['valor'], 2) }}</span>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-md-3">
            <div class="info-box">
                <span class="info-box-icon text-bg-danger shadow-sm"><i class="bi bi-exclamation-triangle"></i></span>
                <div class="info-box-content">
                    <span class="info-box-text">Stock bajo (≤ {{ $stockMinimo }})</span>
                    <span class="info-box-number">{{ $resumen['stock_bajo'] }}</span>
                </div>
            </div>
        </div>
    </div>

    {{-- Existencias --}}
    <div class="card mb-4">
        <div class="card-header">
            <div class="d-flex flex-wrap gap-2 align-items-center justify-content-between">
                <a href="{{ route('inventario.create') }}" class="btn btn-primary">
                    <i class="bi bi-plus-lg"></i> Registrar movimiento
                </a>

                <form action="{{ route('inventario.index') }}" method="GET" class="d-flex flex-wrap gap-2">
                    <input type="text"
                           name="buscar"
                           class="form-control"
                           placeholder="Código o nombre"
                           value="{{ $filtros['buscar'] ?? '' }}">

                    <select name="estado" class="form-control">
                        <option value="">Todos</option>
                        <option value="bajo" {{ ($filtros['estado'] ?? '') === 'bajo' ? 'selected' : '' }}>Stock bajo</option>
                        <option value="agotado" {{ ($filtros['estado'] ?? '') === 'agotado' ? 'selected' : '' }}>Agotados</option>
                    </select>

                    <button type="submit" class="btn btn-secondary">Filtrar</button>

                    @if(!empty($filtros['buscar']) || !empty($filtros['estado']))
                        <a href="{{ route('inventario.index') }}" class="btn btn-outline-secondary">Limpiar</a>
                    @endif
                </form>
            </div>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Código</th>
                        <th>Producto</th>
                        <th>Categoría</th>
                        <th>Marca</th>
                        <th>Precio</th>
                        <th>Stock</th>
                        <th>Valor</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($productos as $producto)
                        <tr>
                            <td>{{ $producto->codigo }}</td>
                            <td>
                                {{ $producto->nombre }}
                                @unless($producto->activo)
                                    <span class="badge text-bg-secondary">Inactivo</span>
                                @endunless
                            </td>
                            <td>{{ $producto->categoria->nombre }}</td>
                            <td>{{ $producto->marca->nombre }}</td>
                            <td>$ {{ number_format($producto->precio, 2) }}</td>
                            <td>
                                @if($producto->stock === 0)
                                    <span class="badge text-bg-danger">Agotado</span>
                                @elseif($producto->stock <= $stockMinimo)
                                    <span class="badge text-bg-warning">{{ $producto->stock }}</span>
                                @else
                                    <span class="badge text-bg-success">{{ $producto->stock }}</span>
                                @endif
                            </td>
                            <td>$ {{ number_format($producto->stock * $producto->precio, 2) }}</td>
                            <td>
                                <a href="{{ route('inventario.show', $producto) }}" class="btn btn-info btn-sm">
                                    Kardex
                                </a>

                                @if($producto->activo)
                                    <a href="{{ route('inventario.create', ['producto' => $producto->id]) }}"
                                       class="btn btn-primary btn-sm">
                                        Movimiento
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center">
                                No se encontraron productos.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Últimos movimientos --}}
    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0"><i class="bi bi-clock-history me-2"></i>Últimos movimientos</h5>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Fecha</th>
                        <th>Producto</th>
                        <th>Tipo</th>
                        <th>Cantidad</th>
                        <th>Stock anterior</th>
                        <th>Stock nuevo</th>
                        <th>Motivo</th>
                        <th>Usuario</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($movimientos as $movimiento)
                        <tr>
                            <td>{{ $movimiento->created_at->format('d/m/Y H:i') }}</td>
                            <td>{{ $movimiento->producto->nombre }}</td>
                            <td>
                                <span class="badge text-bg-{{ $movimiento->color }}">
                                    {{ \App\Models\MovimientoInventario::TIPOS[$movimiento->tipo] }}
                                </span>
                            </td>
                            <td>{{ $movimiento->diferencia > 0 ? '+' : '' }}{{ $movimiento->diferencia }}</td>
                            <td>{{ $movimiento->stock_anterior }}</td>
                            <td>{{ $movimiento->stock_nuevo }}</td>
                            <td>{{ $movimiento->motivo ?? '—' }}</td>
                            <td>{{ $movimiento->usuario->name ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center">
                                Aún no hay movimientos registrados.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@stop
