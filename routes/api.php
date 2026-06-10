<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\PedidoController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

/*
|--------------------------------------------------------------------------
| API v1
|--------------------------------------------------------------------------
*/

Route::prefix('v1')->name('v1.')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Rutas públicas
    |--------------------------------------------------------------------------
    */

    Route::get(
        'productos',
        [ProductoController::class, 'index']
    );

    Route::get(
        'productos/{producto}',
        [ProductoController::class, 'show']
    );

    Route::post(
        'productos',
        [ProductoController::class, 'store']
    );

    Route::get(
        'categorias',
        [CategoriaController::class, 'index']
    );

    Route::get(
        'categorias/{categoria}/productos',
        [CategoriaController::class, 'productos']
    );

    Route::post(
        'pedidos',
        [PedidoController::class, 'store']
    );

    Route::get(
        'pedidos/{pedido}',
        [PedidoController::class, 'show']
    );

    /*
    |--------------------------------------------------------------------------
    | Rutas protegidas
    |--------------------------------------------------------------------------
    */

    Route::middleware('auth:sanctum')->group(function () {

        Route::get(
            '/me',
            [AuthController::class, 'me']
        );

        Route::put(
            'productos/{producto}',
            [ProductoController::class, 'update']
        );

        Route::delete(
            'productos/{producto}',
            [ProductoController::class, 'destroy']
        );

        Route::apiResource(
            'categorias',
            CategoriaController::class
        )->except(['index']);
    });
});

/*
|--------------------------------------------------------------------------
| API v2
|--------------------------------------------------------------------------
*/

Route::prefix('v2')->name('v2.')->group(function () {

    Route::get(
        'productos',
        [ProductoController::class, 'index']
    );

});
