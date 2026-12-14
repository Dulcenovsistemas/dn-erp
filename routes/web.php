<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\SucursalController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\CategoriaController;
use App\Http\Controllers\Admin\ProductoController;
use App\Http\Controllers\Admin\ProductoVarianteController;
use App\Http\Controllers\Admin\InventarioController;
use App\Http\Controllers\Admin\OrdenVentaController;
use App\Http\Controllers\Admin\OrdenVentaDetalleController;
use App\Http\Controllers\Admin\OrdenVentaMermaController;
use App\Http\Controllers\Admin\OrdenVentaGastosController;
use App\Http\Controllers\Admin\CorteController;
use App\Http\Controllers\Admin\RemisionController;
use App\Http\Controllers\Admin\MovimientoInventarioController;
use App\Http\Controllers\PedidoGlobalController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\PedidoMaximoController;
use App\Http\Controllers\Admin\ZonaController;
use App\Http\Controllers\Admin\ProductoZonaController;
use App\Http\Controllers\MetaController;
use App\Http\Controllers\Admin\ReporteController;

use App\Livewire\OrdenVentaGastos;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';


/*
|--------------------------------------------------------------------------
| ADMIN
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin|pedidos|gerente'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::resource('zonas', ZonaController::class)
            ->names('zonas');

        // CRUD base
        Route::resource('sucursales', SucursalController::class);
        Route::resource('usuarios', UserController::class);
        Route::resource('categorias', CategoriaController::class);

        Route::resource('productos', ProductoController::class)
            ->except(['show']);

        Route::resource('productos.variantes', ProductoVarianteController::class)
            ->except(['show']);

        // INVENTARIO POR SUCURSAL
        Route::get(
            'sucursales/{sucursal}/inventario',
            [InventarioController::class, 'index']
        )->name('sucursales.inventario.index');

        Route::get(
            'sucursales/{sucursal}/inventario/editar',
            [InventarioController::class, 'edit']
        )->name('sucursales.inventario.edit');

        Route::post(
            'sucursales/{sucursal}/inventario',
            [InventarioController::class, 'update']
        )->name('sucursales.inventario.update');

        Route::get(
            'sucursales/{sucursal}/inventario/movimientos',
            [InventarioController::class, 'movimientos']
        )->name('sucursales.inventario.movimientos');

        Route::resource('movimientos', MovimientoInventarioController::class);

        Route::resource('ordenes', OrdenVentaController::class)
        ->parameters(['ordenes' => 'orden'])
        ->except(['destroy']);


        Route::patch(
            'ordenes/{orden}/estado',
            [OrdenVentaController::class, 'cambiarEstado']
        )->name('ordenes.estado');

        Route::post(
            'ordenes/{orden}/detalle',
            [OrdenVentaDetalleController::class, 'store']
        )->name('ordenes.detalle.store');

        Route::get(
            'ordenes/{orden}/mermas',
            [OrdenVentaMermaController::class, 'index']
        )->name('ordenes.mermas');

        Route::get(
            'ordenes/{orden}/mermas',
            [OrdenVentaMermaController::class, 'index']
        )->name('ordenes.mermas.index');

        Route::get(
        'ordenes/{orden}/gastos',
            [OrdenVentaGastosController::class, 'index']
        )->name('ordenes.gastos.index');

        Route::delete('ordenes/{orden}', 
            [OrdenVentaController::class, 'destroy']
        )->name('ordenes.destroy');

        Route::patch('ordenes/{orden}/estado', 
            [OrdenVentaController::class, 'cambiarEstado']
        )->name('ordenes.cambiarEstado');

        Route::get(
            'ordenes/{orden}/pdf',
            [OrdenVentaController::class, 'pdf']
        )->name('ordenes.pdf');


        Route::resource('cortes', CorteController::class)
        ->only(['index', 'create', 'store', 'show']);

        Route::resource('remisiones', RemisionController::class)
        ->parameters([
            'remisiones' => 'remision'
        ]);

          Route::patch('remisiones/{remision}/estado', 
            [RemisionController::class, 'cambiarEstado']
        )->name('remisiones.cambiarEstado');

            

        Route::resource('pedidos', PedidoController::class);

      
       // ============================================================
        // PEDIDOS INDIVIDUALES
        // ============================================================

        
        Route::get(
            'pedidos/anterior/{zona}',
            [PedidoController::class, 'anterior']
        )->name('pedidos.anterior');

        // Exportar pedido a Excel
        Route::get(
            'pedidos/{pedido}/exportar',
            [PedidoController::class, 'exportarExcel']
        )->name('pedidos.exportar');

        // CRUD de pedidos individuales
        Route::resource('pedidos', PedidoController::class);


        // ============================================================
        // PEDIDOS GLOBALES
        // ============================================================

        // Exportar pedidos globales a Excel
        Route::get(
            'pedidos-globales/{pedidoGlobal}/exportar',
            [PedidoGlobalController::class, 'exportarExcel']
        )->name('pedidos.globales.exportar');

        Route::post(
            'pedidos-globales/generar',
            [PedidoGlobalController::class, 'generar']
        )->name('pedidos.globales.generar');

        Route::resource(
            'pedidos-globales',
            PedidoGlobalController::class
        )
            ->parameters([
                'pedidos-globales' => 'pedidoGlobal'
            ])
            ->names('pedidos.globales')
            ->except(['create', 'store']);

        // Cambiar estatus del pedido global
        Route::patch(
            'pedidos-globales/{pedidoGlobal}/estatus',
            [PedidoGlobalController::class, 'cambiarEstatus']
        )->name('pedidos.globales.estatus');


        // ============================================================
        // PEDIDOS MÁXIMOS
        // ============================================================

        Route::resource(
            'pedidos-maximos',
            PedidoMaximoController::class
        )
            ->parameters([
                'pedidos-maximos' => 'pedidoMaximo'
            ])
            ->names('pedidos.maximos');




        // PEDIDO ANTERIOR
        Route::get(
            'pedidos/anterior/{zona}',
            [PedidoController::class, 'anterior']
        )->name('pedidos.anterior');

        Route::resource('pedidos', PedidoController::class);

        Route::get(
            'pedidos/{pedido}/exportar',
            [PedidoController::class, 'exportarExcel']
        )->name('pedidos.exportar');


        Route::patch(
            'pedidos-globales/{pedidoGlobal}/estatus',
            [PedidoGlobalController::class, 'cambiarEstatus']
        )->name('pedidos.globales.estatus');


        // PRODUCTOS POR ZONA
        Route::get(
            'productos-zona',
            [ProductoZonaController::class, 'index']
        )->name('productos-zona.index');

        Route::put(
            'productos-zona/{zona}',
            [ProductoZonaController::class, 'update']
        )->name('productos-zona.update');

        // ============================================================
        // METAS
        // ============================================================

        Route::get('metas', [MetaController::class, 'index'])
            ->name('metas.index');


        // ============================================================
        // REPORTES Y ESTADÍSTICAS
        // ============================================================

        Route::get('reportes', [ReporteController::class, 'index'])
            ->name('reportes.index');

});

        
        
