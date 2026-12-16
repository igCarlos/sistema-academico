<?php

namespace Tests\Feature;

use App\Models\Categoria;
use App\Models\Marca;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InventarioTest extends TestCase
{
    use RefreshDatabase;

    private function crearProducto(int $stock = 10): Producto
    {
        $categoria = Categoria::create(['nombre' => 'Bebidas', 'activo' => true]);
        $marca = Marca::create(['nombre' => 'Genérica', 'activo' => true]);

        return Producto::create([
            'codigo' => 'P-001',
            'nombre' => 'Agua 1L',
            'precio' => 12.50,
            'stock' => $stock,
            'categoria_id' => $categoria->id,
            'marca_id' => $marca->id,
            'activo' => true,
        ]);
    }

    public function test_las_vistas_cargan(): void
    {
        $user = User::factory()->create();
        $producto = $this->crearProducto();

        $this->actingAs($user)->get(route('inventario.index'))->assertOk()->assertSee('Agua 1L');
        $this->actingAs($user)->get(route('inventario.create'))->assertOk();
        $this->actingAs($user)->get(route('inventario.show', $producto))->assertOk();
    }

    public function test_entrada_suma_stock_y_registra_movimiento(): void
    {
        $user = User::factory()->create();
        $producto = $this->crearProducto(10);

        $this->actingAs($user)->post(route('inventario.store'), [
            'producto_id' => $producto->id,
            'tipo' => 'entrada',
            'cantidad' => 5,
            'motivo' => 'Compra',
        ])->assertRedirect(route('inventario.index'));

        $this->assertSame(15, $producto->fresh()->stock);
        $this->assertDatabaseHas('movimientos_inventario', [
            'producto_id' => $producto->id,
            'user_id' => $user->id,
            'tipo' => 'entrada',
            'stock_anterior' => 10,
            'stock_nuevo' => 15,
        ]);
    }

    public function test_salida_no_puede_dejar_stock_negativo(): void
    {
        $user = User::factory()->create();
        $producto = $this->crearProducto(3);

        $this->actingAs($user)->post(route('inventario.store'), [
            'producto_id' => $producto->id,
            'tipo' => 'salida',
            'cantidad' => 4,
        ])->assertSessionHasErrors('cantidad');

        $this->assertSame(3, $producto->fresh()->stock);
        $this->assertDatabaseCount('movimientos_inventario', 0);
    }

    public function test_ajuste_reemplaza_el_stock(): void
    {
        $user = User::factory()->create();
        $producto = $this->crearProducto(10);

        $this->actingAs($user)->post(route('inventario.store'), [
            'producto_id' => $producto->id,
            'tipo' => 'ajuste',
            'cantidad' => 0,
            'motivo' => 'Conteo físico',
        ])->assertSessionHasNoErrors();

        $this->assertSame(0, $producto->fresh()->stock);
    }

    public function test_requiere_autenticacion(): void
    {
        $this->get(route('inventario.index'))->assertRedirect(route('login'));
    }
}
