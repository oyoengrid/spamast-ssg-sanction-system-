<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Admin\UserController;

// ==========================================
// LANDING PAGE
// ==========================================

Route::get('/', function () {
    if (auth()->check()) {
        return match (auth()->user()->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'ssg_officer' => redirect()->route('officer.dashboard'),
            'adviser' => redirect()->route('adviser.dashboard'),
            'student' => redirect()->route('student.dashboard'),
            default => abort(403, 'Invalid user role.'),
        };
    }

    return view('welcome');
})->name('home');


// ==========================================
// GUEST AUTHENTICATION ROUTES
// ==========================================

Route::middleware('guest')->group(function () {

    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');

    // Student Registration
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.submit');

});


// ==========================================
// AUTHENTICATED ROUTES
// ==========================================

Route::middleware('auth')->group(function () {

    // ADMIN ROUTES
    Route::middleware('role:admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {

            Route::get('/dashboard', [DashboardController::class, 'admin'])
                ->name('dashboard');

            Route::resource('users', UserController::class)
                ->except(['show']);

            Route::patch('/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])
                ->name('users.toggle-status');
        });


    // SSG OFFICER ROUTES
    Route::middleware('role:ssg_officer')->group(function () {

        Route::get('/officer/dashboard', [DashboardController::class, 'officer'])
            ->name('officer.dashboard');

    });


    // ADVISER ROUTES
    Route::middleware('role:adviser')->group(function () {

        Route::get('/adviser/dashboard', [DashboardController::class, 'adviser'])
            ->name('adviser.dashboard');

    });


    // STUDENT ROUTES
    Route::middleware('role:student')->group(function () {

        Route::get('/student/dashboard', [DashboardController::class, 'student'])
            ->name('student.dashboard');

    });


    // LOGOUT
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

});
