<?php

use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Payment routes
Route::prefix('api/payments')->group(function () {
    Route::post('/process', [PaymentController::class, 'processPayment']);
    Route::post('/validate', [PaymentController::class, 'validateCard']);
    Route::post('/refund', [PaymentController::class, 'refund']);
});

// Profile routes
Route::prefix('api/profile')->group(function () {
    Route::get('/{id}', [ProfileController::class, 'getProfile']);
    Route::put('/{id}', [ProfileController::class, 'updateProfile']);
});

// Health check
Route::get('/health', function () {
    return response()->json(['status' => 'healthy', 'service' => 'customer-portal']);
});
