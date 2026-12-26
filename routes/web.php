<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\RoomController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'authenticate'])->name('login.authenticate');
});

Route::middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard.index');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');
    Route::get('/dashboard/show', [DashboardController::class, 'show'])->name('dashboard.show');
    Route::get('/dashboard/edit', [DashboardController::class, 'edit'])->name('dashboard.edit');
    Route::put('/dashboard/edit', [DashboardController::class, 'update'])->name('dashboard.update');

    Route::middleware('role:pemilik_kos')->group(function () {
        Route::resource('/user', UserController::class);
        Route::resource('/property', PropertyController::class)->except(['index', 'show']);
        Route::resource('/facility', FacilityController::class)->except(['index', 'show']);
    });

    Route::middleware('role:pemilik_kos,pengelola')->group(function () {
        Route::resource('/property', PropertyController::class)->only(['index', 'show']);
        Route::resource('/facility', FacilityController::class)->only(['index', 'show']);
        Route::resource('/room', RoomController::class);
    });

    Route::get('/setting', [SettingController::class, 'index'])->name('setting.index');
    Route::put('/setting', [SettingController::class, 'update'])->name('setting.update');

    Route::post('/switch-user', [AuthController::class, 'switchUser'])->name('switch-user');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});
