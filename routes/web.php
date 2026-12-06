<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\AuthController;

// Public homepage
Route::get('/', function () {
    return view('welcome');
});

// Routes for visitors who are not logged in
Route::middleware('guest')->group(function () {

    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    // Registration
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);

});

// Routes for logged-in users
Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Course Search Route
    Route::get('/courses/search', [CourseController::class, 'search'])
        ->name('courses.search');

    // Student Data Route
    Route::get('/students/data', [StudentController::class, 'data'])
        ->name('students.data');

    // Course and Student Resource Routes
    Route::resource('courses', CourseController::class);
    Route::resource('students', StudentController::class);

});
