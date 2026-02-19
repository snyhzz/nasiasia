<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Driver\LocationController;
use App\Http\Controllers\TrackingController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Public API untuk tracking (bisa diakses tanpa login)
Route::get('/tracking/{orderNumber}', [TrackingController::class, 'getTrackingData']);
Route::get('/driver-location/{order}', [TrackingController::class, 'getDriverLocation']);

// Protected API untuk driver (perlu authentication)
Route::middleware(['auth:sanctum', 'role:driver'])->group(function () {
    Route::post('/driver/location/update', [LocationController::class, 'updateApi']);
});
