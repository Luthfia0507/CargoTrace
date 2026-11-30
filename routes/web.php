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
use App\Http\Controllers\EtaDelayController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::get('/tracking', [ShipmentController::class, 'index'])
        ->name('tracking.index');

    Route::get('/shipments', [ShipmentController::class, 'index'])
        ->name('shipments.index');

    Route::get('/shipments/create', [ShipmentController::class, 'create'])
        ->middleware('role:admin,operator')
        ->name('shipments.create');

    Route::get('/shipments/{shipment}', [ShipmentController::class, 'show'])
        ->name('shipments.show');

    Route::get('/shipments/{shipment}/journey', [ShipmentJourneyController::class, 'index'])
        ->name('shipments.journey.index');

    Route::get('/shipments/{shipment}/journey/{leg}/road-route', [ShipmentJourneyController::class, 'roadRoute'])
        ->name('shipments.journey.road-route');

    Route::get('/eta-delay', [EtaDelayController::class, 'index'])
    ->name('eta-delay.index');

    Route::middleware('role:admin')->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
    });

    Route::middleware('role:admin,operator')->group(function () {
        Route::post('/shipments', [ShipmentController::class, 'store'])
            ->name('shipments.store');

        Route::put('/shipments/{shipment}/status', [ShipmentController::class, 'updateStatus'])
            ->name('shipments.status');

        // Exception Management
        Route::get('/exceptions', [ExceptionController::class, 'index'])
            ->name('exceptions.index');

        Route::post(
            '/shipments/{shipment}/exceptions',
            [ShipmentController::class, 'storeException']
        )->name('shipments.exceptions.store');

        Route::patch(
            '/shipments/{shipment}/exceptions/{exception}/investigate',
            [ShipmentController::class, 'investigateException']
        )->name('shipments.exceptions.investigate');

        Route::patch(
            '/shipments/{shipment}/exceptions/{exception}/resolve',
            [ShipmentController::class, 'resolveException']
        )->name('shipments.exceptions.resolve');

        // Reports
        Route::get('/reports', [ReportController::class, 'index'])
            ->name('reports.index');

        // Shipment Journey
        Route::post(
            '/shipments/{shipment}/journey',
            [ShipmentJourneyController::class, 'store']
        )->name('shipments.journey.store');

        Route::get(
            '/shipments/{shipment}/journey/{leg}/edit',
            [ShipmentJourneyController::class, 'edit']
        )->name('shipments.journey.edit');

        Route::put(
            '/shipments/{shipment}/journey/{leg}',
            [ShipmentJourneyController::class, 'update']
        )->name('shipments.journey.update');

        Route::delete(
            '/shipments/{shipment}/journey/{leg}',
            [ShipmentJourneyController::class, 'destroy']
        )->name('shipments.journey.destroy');

        // Data pendukung operasional
        Route::resource('customers', CustomerController::class);
        Route::resource('carriers', CarrierController::class);
        Route::resource('locations', LocationController::class)->except(['show']);
    });
});