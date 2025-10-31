<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\TutorController;
use App\Http\Controllers\Api\HomePageController;
use App\Http\Controllers\Api\BookingController;
Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::post('/register', [\App\Http\Controllers\AuthController::class, 'register']);
Route::post('/login', [\App\Http\Controllers\AuthController::class, 'login']);
Route::middleware('auth:api')->group(function () {
    
});
// Route::prefix('tutors')->group(function () {
//     Route::get('/search', [TutorController::class, 'searchTutors']);
//     Route::get('/{id}', [TutorController::class, 'getTutorById']);
// });


Route::get('/tutors', [HomePageController::class, 'homepagetutors']);
Route::get('/tutors/{id}', [HomePageController::class, 'homepageindividualtutors']);
Route::get('/category', [HomePageController::class, 'homepagecategory']);




Route::apiResource('users', \App\Http\Controllers\UserController::class);

    Route::post('/booktutors', [BookingController::class, 'storebooking']);
    Route::get('/inquirytutors/{userId}', [BookingController::class, 'getinquirytutors']);
    Route::get('/completedinquirytutors/{userId}', [BookingController::class, 'getInquiryCompletedTutors']);
    Route::apiResource('teaching-classes', \App\Http\Controllers\TeachingClassController::class);
    Route::apiResource('bookings', \App\Http\Controllers\BookingController::class); 
    Route::apiResource('reviews', \App\Http\Controllers\ReviewsController::class);