{{-- Mensajes flash. Se cierran solos (public/js/alertas.js) o con la ✕ --}}
@foreach(['success' => 'success', 'error' => 'danger', 'warning' => 'warning', 'info' => 'info'] as $clave => $color)
    @if(session($clave))
        <div class="alert alert-{{ $color }} alert-dismissible fade show" role="alert" data-auto-cerrar>
            {{ session($clave) }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
        </div>
    @endif
@endforeach
