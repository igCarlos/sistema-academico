@extends('adminlte::page')

@section('title', 'Kardex de Producto')

@section('content_header')
    <h1>Kardex: {{ $producto->nombre }}</h1>
@stop

@section('content')

    <div class="card mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-3"><strong>Código:</strong> {{ $producto->codigo }}</div>
                <div class="col-md-3"><strong>Categoría:</strong> {{ $producto->categoria->nombre }}</div>
                <div class="col-md-3"><strong>Marca:</strong> {{ $producto->marca->nombre }}</div>
                <div class="col-md-3"><strong>Precio:</strong> $ {{ number_format($producto->precio, 2) }}</div>
            </div>
            <hr>
            <p class="mb-3">
                <strong>Stock actual:</strong> {{ $producto->stock }} unidades
                &nbsp;·&nbsp;
                <strong>Valor:</strong> $ {{ number_format($producto->stock * $producto->precio, 2) }}
            </p>

            @if($producto->activo)
                <a href="{{ route('inventario.create', ['producto' => $producto->id]) }}" class="btn btn-primary">
                    Registrar movimiento
                </a>
            @endif

            <a href="{{ route('inventario.index') }}" class="btn btn-secondary">
                Regresar
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="card-title mb-0"><i class="bi bi-clock-history me-2"></i>Historial de movimientos</h5>
        </div>

        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Fecha</th>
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
                            <td colspan="7" class="text-center">
                                Este producto aún no tiene movimientos.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            {{ $movimientos->links() }}
        </div>
    </div>

@stop
