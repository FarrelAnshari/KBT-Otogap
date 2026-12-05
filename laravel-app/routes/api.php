<?php

use App\Http\Controllers\Api\ApiActivityController;
use App\Http\Controllers\Api\ApiAnalyticsController;
use App\Http\Controllers\Api\ApiAuthController;
use App\Http\Controllers\Api\ApiWorkshopController;
use App\Http\Controllers\Api\ApiBookingController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::post('/register', [ApiAuthController::class, 'register']);
Route::post('/login', [ApiAuthController::class, 'login']);

// Workshop routes (public)
Route::get('/workshops', [ApiWorkshopController::class, 'index']);
Route::get('/workshops/{slug}', [ApiWorkshopController::class, 'show']);
Route::get('/categories', [ApiWorkshopController::class, 'categories']);
Route::get('/stats', [ApiAnalyticsController::class, 'stats']);

// Protected routes
Route::middleware('auth:sanctum')->group(function () {
    // Auth
    Route::post('/logout', [ApiAuthController::class, 'logout']);
    Route::get('/user', [ApiAuthController::class, 'user']);
    
    // Bookings
    Route::middleware('role:customer')->post('/bookings', [ApiBookingController::class, 'store']);
    Route::middleware('role:customer')->get('/bookings', [ApiBookingController::class, 'index']);

    // Activity (Admin only)
    Route::middleware('role:admin')->get('/activities', [ApiActivityController::class, 'index']);

    // Analytics (Admin only)
    Route::middleware('role:admin')->get('/analytics/overview', [ApiAnalyticsController::class, 'overview']);
    Route::middleware('role:admin')->get('/analytics/recent-activity', [ApiAnalyticsController::class, 'recentActivity']);
});
