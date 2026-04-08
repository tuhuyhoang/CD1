<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\EnrollmentController;

Route::get('/', function () {
    return redirect('/dashboard');
});

Route::get('/dashboard', [CourseController::class, 'dashboard'])
    ->name('dashboard');

Route::get('/courses/trashed', [CourseController::class, 'trashed'])
    ->name('courses.trashed');
Route::post('/courses/{id}/restore', [CourseController::class, 'restore'])
    ->name('courses.restore');
Route::resource('courses', CourseController::class);

Route::resource('lessons', LessonController::class);

Route::resource('enrollments', EnrollmentController::class)
    ->only(['index', 'create', 'store']);
