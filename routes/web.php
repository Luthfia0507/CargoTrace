<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ShipmentController;
use App\Http\Controllers\CarrierController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\ExceptionController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\ShipmentJourneyController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return redirect()->route('login');
});

// Authentication
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');
});

// Authenticated Users
Route::middleware('auth')->group(function () {

    // Admin Only
    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class)
            ->except(['show']);
    });

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Tracking
    Route::get('/tracking', [ShipmentController::class, 'index'])
        ->name('tracking.index');

    // Exceptions
    Route::get('/exceptions', [ExceptionController::class, 'index'])
        ->name('exceptions.index');

    // Shipment Management - Admin & Operator
    // IMPORTANT: Create route must be before {shipment}
    Route::middleware('role:admin,operator')->group(function () {

        Route::get('/shipments/create', [ShipmentController::class, 'create'])
            ->name('shipments.create');

    });

    // Shipment Viewing - All Authenticated Users
    Route::get('/shipments', [ShipmentController::class, 'index'])
        ->name('shipments.index');

    Route::get('/shipments/{shipment}', [ShipmentController::class, 'show'])
        ->name('shipments.show');

    // Shipment Journey - Viewing
    Route::get('/shipments/{shipment}/journey', [ShipmentJourneyController::class, 'index'])
        ->name('shipments.journey.index');

    // Reports
    Route::get('/reports', [ReportController::class, 'index'])
        ->name('reports.index');

    // Management Modules - Admin & Operator
    Route::middleware('role:admin,operator')->group(function () {

        // Shipment Management
        Route::post('/shipments', [ShipmentController::class, 'store'])
            ->name('shipments.store');

        Route::put('/shipments/{shipment}/status', [ShipmentController::class, 'updateStatus'])
            ->name('shipments.status');

        // Shipment Exceptions
        Route::post('/shipments/{shipment}/exceptions', [ShipmentController::class, 'storeException'])
            ->name('shipments.exceptions.store');

        Route::patch('/shipments/{shipment}/exceptions/{exception}/resolve', [ShipmentController::class, 'resolveException'])
            ->name('shipments.exceptions.resolve');

        // Shipment Journey Management
        Route::post('/shipments/{shipment}/journey', [ShipmentJourneyController::class, 'store'])
            ->name('shipments.journey.store');

        Route::get('/shipments/{shipment}/journey/{leg}/edit', [ShipmentJourneyController::class, 'edit'])
            ->name('shipments.journey.edit');

        Route::put('/shipments/{shipment}/journey/{leg}', [ShipmentJourneyController::class, 'update'])
            ->name('shipments.journey.update');

        Route::delete('/shipments/{shipment}/journey/{leg}', [ShipmentJourneyController::class, 'destroy'])
            ->name('shipments.journey.destroy');

        // Customer Management
        Route::resource('customers', CustomerController::class);

        // Carrier Management
        Route::resource('carriers', CarrierController::class);

        // Location Management
        Route::resource('locations', LocationController::class)
            ->except(['show']);
    });

});
