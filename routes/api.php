<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\RoleController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\ProductoController;
use App\Http\Controllers\Api\ClienteController;
use App\Http\Controllers\Api\VentaController;
use App\Http\Controllers\Api\InventarioController;
use App\Http\Controllers\Api\ReporteController;

// =====================================
// AUTH
// =====================================
Route::post('/auth/login', [AuthController::class, 'login']);
Route::post('/auth/register', [AuthController::class, 'register']);

// =====================================
// RUTAS PROTEGIDAS JWT
// =====================================
Route::middleware('auth:api')->group(function () {

    Route::get('/auth/profile', [AuthController::class, 'profile']);

    // =====================================
    // USERS
    // =====================================
    Route::get('/users', [UserController::class, 'index']);
    Route::post('/users', [UserController::class, 'store']);
    Route::post('/users/{id}', [UserController::class, 'update']);
    Route::delete('/users/{id}', [UserController::class, 'destroy']);
    Route::put('/estadoUsers/{id}', [UserController::class, 'estadoUsuario']);

    // =====================================
    // ROLES
    // =====================================
    Route::get('/roles', [RoleController::class, 'index']);

    // =====================================
    // PRODUCTOS
    // =====================================
    Route::apiResource('productos', ProductoController::class);

    // =====================================
    // CLIENTES
    // =====================================
    Route::apiResource('clientes', ClienteController::class);

    // =====================================
    // VENTAS
    // =====================================
    Route::prefix('ventas')->group(function () {

        Route::get('/', [VentaController::class, 'index']);
        Route::post('/', [VentaController::class, 'store']);
    });

    // =====================================
    // INVENTARIO
    // =====================================
    Route::prefix('inventario')->group(function () {

        Route::get('/', [InventarioController::class, 'index']);

        Route::get('/{id}', [InventarioController::class, 'show']);

        Route::get('/producto/{id}', [InventarioController::class, 'producto']);

        Route::post('/entrada', [InventarioController::class, 'entrada']);

        Route::post('/ajuste', [InventarioController::class, 'ajuste']);
    });

    // =====================================
    // REPORTES
    // =====================================
    Route::prefix('reportes')->group(function () {

        // CONSULTAS

        Route::get(
            '/ventas',
            [ReporteController::class, 'ventas']
        );

        Route::get(
            '/productos-mas-vendidos',
            [ReporteController::class, 'productosMasVendidos']
        );

        Route::get(
            '/inventario',
            [ReporteController::class, 'inventario']
        );

        Route::get(
            '/movimientos',
            [ReporteController::class, 'movimientos']
        );

        // EXPORTAR EXCEL

        Route::get(
            '/ventas/excel',
            [ReporteController::class, 'ventasExcel']
        );

        Route::get(
            '/productos-mas-vendidos/excel',
            [ReporteController::class, 'productosMasVendidosExcel']
        );

        Route::get(
            '/inventario/excel',
            [ReporteController::class, 'inventarioExcel']
        );

        Route::get(
            '/movimientos/excel',
            [ReporteController::class, 'movimientosExcel']
        );
    });
});