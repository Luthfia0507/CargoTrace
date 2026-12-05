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
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\ShipmentEditController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');
});

Route::middleware('auth')->group(function () {

    // DASHBOARD
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // LOGOUT
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // SHIPMENTS DAN TRACKING
    Route::get('/tracking', [ShipmentController::class, 'index'])
        ->name('tracking.index');

    Route::get('/shipments', [ShipmentController::class, 'index'])
        ->name('shipments.index');

    Route::get('/shipments/create', [ShipmentController::class, 'create'])
        ->middleware('role:admin,operator')
        ->name('shipments.create');

    Route::get('/shipments/{shipment}', [ShipmentController::class, 'show'])
        ->name('shipments.show');

    // SHIPMENT JOURNEY
    Route::get('/shipments/{shipment}/journey', [ShipmentJourneyController::class, 'index'])
        ->name('shipments.journey.index');

    Route::get('/shipments/{shipment}/journey/{leg}/road-route', [ShipmentJourneyController::class, 'roadRoute'])
        ->name('shipments.journey.road-route');

    // NOTIFICATIONS
    Route::get('/notifications', [NotificationController::class, 'index'])
        ->name('notifications.index');

    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])
        ->name('notifications.read-all');

    Route::patch('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])
        ->name('notifications.read');

    // ADMIN ONLY
    Route::middleware('role:admin')->group(function () {
        Route::get('/audit-logs', [AuditLogController::class, 'index'])
            ->name('audit-logs.index');

        Route::resource('users', UserController::class)
            ->except(['show']);
    });

    // ADMIN DAN OPERATOR
    Route::middleware('role:admin,operator')->group(function () {

        Route::get('/eta-delay', [EtaDelayController::class, 'index'])
            ->name('eta-delay.index');

        // SHIPMENT CRUD
        Route::post('/shipments', [ShipmentController::class, 'store'])
            ->name('shipments.store');

        Route::delete('/shipments/{shipment}', [ShipmentController::class, 'destroy'])
            ->name('shipments.destroy');

        Route::put('/shipments/{shipment}/status', [ShipmentController::class, 'updateStatus'])
            ->name('shipments.status');

        // EDIT SHIPMENT
        Route::get('/shipments/{shipment}/edit', [ShipmentEditController::class, 'edit'])
            ->name('shipments.edit');

        Route::put('/shipments/{shipment}', [ShipmentEditController::class, 'update'])
            ->name('shipments.update');

        // EXCEPTIONS
        Route::get('/exceptions', [ExceptionController::class, 'index'])
            ->name('exceptions.index');

        Route::get('/exceptions/{id}', [ExceptionController::class, 'show'])
            ->whereNumber('id')
            ->name('exceptions.show');

        Route::get('/exceptions/{id}/edit', [ExceptionController::class, 'edit'])
            ->whereNumber('id')
            ->name('exceptions.edit');

        Route::put('/exceptions/{id}', [ExceptionController::class, 'update'])
            ->whereNumber('id')
            ->name('exceptions.update');

        Route::delete('/exceptions/{id}', [ExceptionController::class, 'destroy'])
            ->whereNumber('id')
            ->name('exceptions.destroy');

        Route::post('/shipments/{shipment}/exceptions', [ShipmentController::class, 'storeException'])
            ->name('shipments.exceptions.store');

        Route::patch('/shipments/{shipment}/exceptions/{exception}/investigate', [ShipmentController::class, 'investigateException'])
            ->name('shipments.exceptions.investigate');

        Route::patch('/shipments/{shipment}/exceptions/{exception}/resolve', [ShipmentController::class, 'resolveException'])
            ->name('shipments.exceptions.resolve');

        // REPORTS
        Route::get('/reports', [ReportController::class, 'index'])
            ->name('reports.index');

        // SHIPMENT JOURNEY MANAGEMENT
        Route::post('/shipments/{shipment}/journey', [ShipmentJourneyController::class, 'store'])
            ->name('shipments.journey.store');

        Route::get('/shipments/{shipment}/journey/{leg}/edit', [ShipmentJourneyController::class, 'edit'])
            ->name('shipments.journey.edit');

        Route::put('/shipments/{shipment}/journey/{leg}', [ShipmentJourneyController::class, 'update'])
            ->name('shipments.journey.update');

        Route::delete('/shipments/{shipment}/journey/{leg}', [ShipmentJourneyController::class, 'destroy'])
            ->name('shipments.journey.destroy');

        // MASTER DATA
        Route::post('/customers/{customer}/reset-password', [CustomerController::class, 'resetPassword'])
            ->name('customers.reset-password');

        Route::resource('customers', CustomerController::class);
        Route::resource('carriers', CarrierController::class);

        Route::resource('locations', LocationController::class)
            ->except(['show']);
    });
});
