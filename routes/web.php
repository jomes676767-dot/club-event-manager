<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/dashboard');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Students: join and leave events.
    Route::middleware('role:student')->group(function () {
        Route::get('/my-events', [RegistrationController::class, 'index'])->name('registrations.index');
        Route::post('/events/{event}/register', [RegistrationController::class, 'store'])->name('events.register');
        Route::delete('/events/{event}/register', [RegistrationController::class, 'destroy'])->name('events.unregister');
    });

    // Admins and officers: manage events and event tasks.
    Route::middleware('role:admin,officer')->group(function () {
        Route::resource('events', EventController::class)->except(['index', 'show']);
        Route::resource('events.tasks', TaskController::class)
            ->shallow()
            ->only(['store', 'edit', 'update', 'destroy']);
    });

    // Admins only: manage sponsors and users.
    Route::middleware('role:admin')->group(function () {
        Route::resource('companies', CompanyController::class)
            ->only(['index', 'store', 'edit', 'update', 'destroy']);
        Route::resource('users', UserController::class)
            ->only(['index', 'update']);
    });

    // Everyone logged in: list and view events.
    Route::resource('events', EventController::class)->only(['index', 'show']);
});