<?php

use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\InventarioController;
use App\Http\Controllers\MarcaController;
use App\Http\Controllers\ProductoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
  return redirect()->route('login');
});

Route::middleware(['auth'])->group(function () {

  Route::view('/dashboard', 'dashboard')
    ->name('dashboard');

  // Módulos en construcción (muestran "Próximamente")
  $modulos = [
    'ventas'     => ['titulo' => 'Ventas', 'icono' => 'bi bi-cart3'],
    'reportes'   => ['titulo' => 'Reportes', 'icono' => 'bi bi-bar-chart-line'],
  ];

  foreach ($modulos as $slug => $modulo) {
    Route::view("/{$slug}", 'modulos.proximamente', $modulo)
      ->name($slug);
  }

  Route::resource('categorias', CategoriaController::class);

  Route::resource('marcas', MarcaController::class);

  Route::resource('productos', ProductoController::class);

  Route::resource('clientes', ClienteController::class);

  // Inventario: los movimientos no se editan ni eliminan (historial)
  Route::resource('inventario', InventarioController::class)
    ->only(['index', 'create', 'store', 'show'])
    ->parameters(['inventario' => 'producto']);
});
