<?php

use Illuminate\Support\Facades\Route;
use App\Http\Middleware\ApiTokenMiddleware;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CargoTraceApiController;

/*
|--------------------------------------------------------------------------
| Public API Routes
|--------------------------------------------------------------------------
*/

Route::middleware('throttle:5,1')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
});

/*
|--------------------------------------------------------------------------
| Protected API Routes
|--------------------------------------------------------------------------
*/

Route::middleware(ApiTokenMiddleware::class)->group(function () {

    // Authentication
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    // Shipments
    Route::get('/shipments', [CargoTraceApiController::class, 'shipments']);
    Route::post('/shipments', [CargoTraceApiController::class, 'storeShipment']);
    Route::get('/shipments/{id}', [CargoTraceApiController::class, 'showShipment']);
    Route::put('/shipments/{id}', [CargoTraceApiController::class, 'updateShipment']);
    Route::patch('/shipments/{id}', [CargoTraceApiController::class, 'updateShipment']);
    Route::delete('/shipments/{id}', [CargoTraceApiController::class, 'destroyShipment']);

    // Tracking
    Route::get('/shipments/{id}/tracking', [CargoTraceApiController::class, 'tracking']);
    Route::post('/shipments/{id}/tracking', [CargoTraceApiController::class, 'storeTracking']);

    // Carriers
    Route::get('/carriers', [CargoTraceApiController::class, 'carriers']);
    Route::post('/carriers', [CargoTraceApiController::class, 'storeCarrier']);

    // Locations
    Route::get('/locations', [CargoTraceApiController::class, 'locations']);
    Route::post('/locations', [CargoTraceApiController::class, 'storeLocation']);

    // Shipment Exceptions
    Route::get('/shipments/{id}/exceptions', [CargoTraceApiController::class, 'exceptions']);
    Route::post('/shipments/{id}/exceptions', [CargoTraceApiController::class, 'storeException']);
    Route::patch('/exceptions/{id}', [CargoTraceApiController::class, 'updateException']);

});