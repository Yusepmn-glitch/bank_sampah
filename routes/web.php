<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SetoranController;

/** --- WEB ROUTES (Auth via Session) --- **/

Route::get('/', function () { return redirect('login'); });

Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'loginWeb']);
    Route::get('register', [AuthController::class, 'showRegister']);
    Route::post('register', [AuthController::class, 'registerWeb']);
});

Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthController::class, 'logoutWeb']);
    Route::get('dashboard', [SetoranController::class, 'index']);
    Route::get('setoran/create', [SetoranController::class, 'create']);
    Route::post('setoran', [SetoranController::class, 'storeWeb']);
    
    // CRUD diakses oleh semua (Admin & Warga untuk perbaikan input)
    Route::get('setoran/{id}/edit', [SetoranController::class, 'edit']);
    Route::put('setoran/{id}', [SetoranController::class, 'updateWeb']);
    Route::delete('setoran/{id}', [SetoranController::class, 'destroyWeb']);

    // Admin Only (Jika ada rute admin masa depan)
    Route::middleware('admin')->group(function () {
        // Rute khusus admin di sini
    });
});
