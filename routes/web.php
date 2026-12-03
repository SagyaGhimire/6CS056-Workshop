
<?php

use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// Public home page
Route::view('/', 'welcome');

// Routes for visitors who are not logged in
Route::middleware('guest')->group(function () {

    // Login routes
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');

    // Registration routes
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');

});

// Routes for authenticated users
Route::middleware('auth')->group(function () {

    // Logout route (POST request)
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Student routes
    Route::resource('students', StudentController::class);

    // Course routes
    Route::resource('courses', CourseController::class);

});
