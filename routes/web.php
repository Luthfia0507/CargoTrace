
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ShipmentController;

// Halaman utama
Route::get('/', function () {
    return redirect()->route('login');
});

// Login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');
});

// Halaman setelah login
Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    // Daftar Shipment
    Route::get('/shipments', [ShipmentController::class, 'index'])
        ->name('shipments.index');

    // Fitur Admin dan Operator
    Route::middleware('role:admin,operator')->group(function () {

        // Form tambah shipment
        Route::get('/shipments/create', [ShipmentController::class, 'create'])
            ->name('shipments.create');

        // Simpan shipment
        Route::post('/shipments', [ShipmentController::class, 'store'])
            ->name('shipments.store');

        // Update status shipment
        Route::put('/shipments/{shipment}/status', [ShipmentController::class, 'updateStatus'])
            ->name('shipments.status');

        // Tambah exception
        Route::post('/shipments/{shipment}/exceptions', [ShipmentController::class, 'storeException'])
            ->name('shipments.exceptions.store');

        // Selesaikan exception
        Route::patch('/shipments/{shipment}/exceptions/{exception}/resolve', [ShipmentController::class, 'resolveException'])
            ->name('shipments.exceptions.resolve');
    });

    // Detail Shipment (letakkan setelah route create)
    Route::get('/shipments/{shipment}', [ShipmentController::class, 'show'])
        ->name('shipments.show');
});
