<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CreacionRapidaTest extends TestCase
{
    use RefreshDatabase;

    public function test_crear_categoria_por_ajax_devuelve_json(): void
    {
        $this->actingAs(User::factory()->create())
            ->postJson(route('categorias.store'), ['nombre' => 'Lácteos', 'activo' => 1])
            ->assertCreated()
            ->assertJsonStructure(['id', 'nombre', 'mensaje'])
            ->assertJson(['nombre' => 'Lácteos']);

        $this->assertDatabaseHas('categorias', ['nombre' => 'Lácteos', 'activo' => true]);
    }

    public function test_crear_marca_por_ajax_devuelve_json(): void
    {
        $this->actingAs(User::factory()->create())
            ->postJson(route('marcas.store'), ['nombre' => 'Acme', 'activo' => 1])
            ->assertCreated()
            ->assertJson(['nombre' => 'Acme']);

        $this->assertDatabaseHas('marcas', ['nombre' => 'Acme']);
    }

    public function test_ajax_sin_nombre_devuelve_errores_de_validacion(): void
    {
        $this->actingAs(User::factory()->create())
            ->postJson(route('categorias.store'), ['activo' => 1])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('nombre');
    }

    public function test_formulario_normal_sigue_redirigiendo(): void
    {
        $this->actingAs(User::factory()->create())
            ->post(route('marcas.store'), ['nombre' => 'Otra', 'activo' => 1])
            ->assertRedirect(route('marcas.index'));
    }

    public function test_formulario_de_producto_muestra_los_modales(): void
    {
        $this->actingAs(User::factory()->create())
            ->get(route('productos.create'))
            ->assertOk()
            ->assertSee('modalCategoria')
            ->assertSee('modalMarca');
    }
}
