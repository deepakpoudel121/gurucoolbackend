<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\TutorController;
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('/register', [\App\Http\Controllers\AuthController::class, 'register']);
Route::post('/login', [\App\Http\Controllers\AuthController::class, 'login']);
Route::middleware('auth:api')->group(function () {
    Route::apiResource('users', \App\Http\Controllers\UserController::class);
    Route::apiResource('teaching-classes', \App\Http\Controllers\TeachingClassController::class);
    Route::apiResource('bookings', \App\Http\Controllers\BookingController::class); 
    Route::apiResource('reviews', \App\Http\Controllers\ReviewsController::class);
});
Route::prefix('tutors')->group(function () {
    Route::get('/search', [TutorController::class, 'searchTutors']);
    Route::get('/{id}', [TutorController::class, 'getTutorById']);
});

