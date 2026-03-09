<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SetoranController;

/** --- API ROUTES (Auth via JWT) --- **/

Route::post('register', [AuthController::class, 'registerApi']);
Route::post('login', [AuthController::class, 'loginApi']);

Route::middleware('jwt.verify')->group(function () {
    Route::get('setoran', [SetoranController::class, 'apiIndex']);
    Route::post('setoran', [SetoranController::class, 'apiStore']);
    Route::put('setoran/{id}', [SetoranController::class, 'apiUpdate']);
    Route::delete('setoran/{id}', [SetoranController::class, 'apiDestroy']);
});
