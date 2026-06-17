<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProductApiController;
use App\Http\Controllers\Api\StockApiController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {

    Route::apiResource(
        'products',
        ProductApiController::class
    )->names('api.products');

    Route::post(
        '/stock/in',
        [StockApiController::class, 'stockIn']
    );

    Route::post(
        '/stock/out',
        [StockApiController::class, 'stockOut']
    );
});
