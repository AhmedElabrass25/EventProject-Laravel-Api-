<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\EventController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// 🧍‍♂️ Auth routes
Route::post("/register", [AuthController::class, 'register']);
Route::post("/login", [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get("/user", [AuthController::class, 'getUser']);
    Route::post("/logout", [AuthController::class, 'logout']);
    // =========================Categories=========================
    Route::get("/categories", [CategoryController::class, 'index']);
    Route::get("/categories/{id}", [CategoryController::class, 'show']);

    Route::middleware('isAdmin')->group(function () {
        Route::post("/categories", [CategoryController::class, 'store']);
        Route::post("/categories/{id}", [CategoryController::class, 'update']);
        Route::delete("/categories/{id}", [CategoryController::class, 'destroy']);
    });
    // ======================Events========================
    Route::get("/events", [EventController::class, 'index']);
    Route::get("/events/{id}", [EventController::class, 'show']);
    Route::middleware('isAdmin')->group(function () {
        Route::post("/events", [EventController::class, 'store']);
        Route::post("/events/{id}", [EventController::class, 'update']);
        Route::delete("/events/{id}", [EventController::class, 'destroy']);
    });
    // =====================Bookings========================
    Route::get("/bookings", [BookingController::class, 'index']);
    Route::get("/bookings/{id}", [BookingController::class, 'show']);
    Route::middleware('isAdmin')->group(function () {
        Route::post("/bookings", [BookingController::class, 'store']);
        Route::post("/bookings/{id}", [BookingController::class, 'update']);
        Route::delete("/bookings/{id}", [BookingController::class, 'destroy']);
    });
});
