{{--
    Creación rápida de categorías y marcas desde el formulario de productos.
    Guarda por AJAX, agrega la opción al <select> y la deja seleccionada,
    sin recargar la página (no se pierde lo capturado del producto).
--}}
@foreach([
    ['id' => 'modalCategoria', 'titulo' => 'Nueva categoría', 'ruta' => route('categorias.store'), 'select' => 'categoria_id'],
    ['id' => 'modalMarca', 'titulo' => 'Nueva marca', 'ruta' => route('marcas.store'), 'select' => 'marca_id'],
] as $modal)
    <div class="modal fade" id="{{ $modal['id'] }}" tabindex="-1" aria-labelledby="{{ $modal['id'] }}Titulo" aria-hidden="true">
        <div class="modal-dialog">
            <form class="modal-content form-creacion-rapida"
                  action="{{ $modal['ruta'] }}"
                  data-select="{{ $modal['select'] }}">

                <div class="modal-header">
                    <h5 class="modal-title" id="{{ $modal['id'] }}Titulo">{{ $modal['titulo'] }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>

                <div class="modal-body">
                    <div class="alert alert-danger d-none" data-errores></div>

                    <div class="mb-3">
                        <label for="{{ $modal['id'] }}Nombre" class="form-label">Nombre</label>
                        <input type="text"
                               name="nombre"
                               id="{{ $modal['id'] }}Nombre"
                               class="form-control"
                               maxlength="100"
                               required>
                    </div>

                    <div class="mb-3">
                        <label for="{{ $modal['id'] }}Descripcion" class="form-label">Descripción</label>
                        <textarea name="descripcion"
                                  id="{{ $modal['id'] }}Descripcion"
                                  class="form-control"
                                  maxlength="1000"></textarea>
                    </div>

                    {{-- Se crea activa para que pueda usarse de inmediato en el producto --}}
                    <input type="hidden" name="activo" value="1">
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-success">Guardar</button>
                </div>
            </form>
        </div>
    </div>
@endforeach

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const token = document.querySelector('meta[name="csrf-token"]').content;

        document.querySelectorAll('.form-creacion-rapida').forEach(function (form) {
            const modalEl = form.closest('.modal');
            const cajaErrores = form.querySelector('[data-errores]');
            const boton = form.querySelector('button[type="submit"]');

            // Al abrir: limpiar el formulario y enfocar el nombre
            modalEl.addEventListener('shown.bs.modal', function () {
                form.reset();
                cajaErrores.classList.add('d-none');
                form.querySelector('[name="nombre"]').focus();
            });

            form.addEventListener('submit', async function (e) {
                e.preventDefault();
                boton.disabled = true;
                cajaErrores.classList.add('d-none');

                try {
                    const respuesta = await fetch(form.action, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': token,
                        },
                        body: new FormData(form),
                    });

                    const datos = await respuesta.json();

                    if (!respuesta.ok) {
                        const mensajes = datos.errors
                            ? Object.values(datos.errors).flat()
                            : [datos.message || 'No se pudo guardar.'];
                        cajaErrores.textContent = mensajes.join(' ');
                        cajaErrores.classList.remove('d-none');
                        return;
                    }

                    // Agregar la nueva opción al select del producto y seleccionarla
                    const select = document.getElementById(form.dataset.select);
                    select.add(new Option(datos.nombre, datos.id, true, true));
                    select.dispatchEvent(new Event('change'));

                    bootstrap.Modal.getOrCreateInstance(modalEl).hide();
                } catch (error) {
                    cajaErrores.textContent = 'Error de conexión. Intente de nuevo.';
                    cajaErrores.classList.remove('d-none');
                } finally {
                    boton.disabled = false;
                }
            });
        });
    });
</script>
