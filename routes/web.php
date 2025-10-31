<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\TutorsController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\BookingSessionController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\LessonProgressController;
use App\Http\Controllers\LessonResourceController;
use App\Http\Controllers\TutorAvailabilityController;
use App\Http\Controllers\TutorBookingInquiryController;
use App\Http\Controllers\TutorSubjectController;
use App\Http\Controllers\ReviewsController;
Route::get('/', function () {
    return "hey";
});


Route::get('/admin/login', function () {
    return view('auth.login');
});

Route::post('/adminlogin', [AdminController::class, 'adminloginSubmit'])->name('admin.login');

Route::middleware([AdminMiddleware::class])->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');


    Route::resource('categories', CategoriesController::class);

    Route::resource('courses', CourseController::class);

    Route::resource('lessons', LessonController::class);

    Route::resource('tutors', TutorsController::class);

    Route::resource('reviews', ReviewsController::class);

    Route::resource('tutorsbookinginquiry', TutorBookingInquiryController::class);

    Route::patch('reviews/{review}/toggle-status', [ReviewsController::class, 'toggleStatus'])
    ->name('reviews.toggle-status');

    // Route::post('/lessons/{lesson}/resources', [LessonResourceController::class, 'store'])->name('lesson-resources.store');
    // Route::delete('/lesson-resources/{lessonResource}', [LessonResourceController::class, 'destroy'])->name('lesson-resources.destroy');


    // Route::resource('enrollments', EnrollmentController::class);
    // Route::get('/my-enrollments', [EnrollmentController::class, 'myEnrollments'])->name('enrollments.my');
    // Route::post('/courses/{course}/enroll', [EnrollmentController::class, 'enroll'])->name('courses.enroll');


    // Route::post('/lessons/{lesson}/progress', [LessonProgressController::class, 'update'])->name('lesson-progress.update');
    // Route::get('/enrollments/{enrollment}/progress', [LessonProgressController::class, 'show'])->name('lesson-progress.show');
    // Route::post('/lessons/{lesson}/complete', [LessonProgressController::class, 'complete'])->name('lesson-progress.complete');


    // Route::resource('reviews', ReviewController::class);
    // Route::get('/courses/{course}/reviews', [ReviewController::class, 'courseReviews'])->name('courses.reviews');
});