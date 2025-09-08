<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


Route::apiResource('users', \App\Http\Controllers\UserController::class);
Route::apiResource('teaching-classes', \App\Http\Controllers\TeachingClassController::class);
Route::apiResource('bookings', \App\Http\Controllers\BookingController::class); 
Route::apiResource('reviews', \App\Http\Controllers\ReviewsController::class);
