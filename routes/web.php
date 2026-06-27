<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ResourceController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\ActivityLogController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

// Root route
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Login routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Public Settings Routes (No Authentication)
|--------------------------------------------------------------------------
*/

Route::get('/settings', [SettingsController::class, 'index'])->name('settings');
Route::post('/settings/update', [SettingsController::class, 'update'])->name('settings.update');

Route::post('/settings/emails', [SettingsController::class, 'storeEmail'])->name('settings.emails.store');
Route::delete('/settings/emails/{email}', [SettingsController::class, 'destroyEmail'])->name('settings.emails.destroy');

Route::post('/settings/users', [SettingsController::class, 'storeUser'])->name('settings.users.store');
Route::get('/settings/users/{user}/edit', [SettingsController::class, 'editUser'])->name('settings.users.edit');
Route::put('/settings/users/{user}', [SettingsController::class, 'updateUser'])->name('settings.users.update');
Route::delete('/settings/users/{user}', [SettingsController::class, 'destroyUser'])->name('settings.users.destroy');

/*
|--------------------------------------------------------------------------
| Protected Routes (Requires Login)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/{type}', [DashboardController::class, 'type'])->name('dashboard.type');

    // Resources
    Route::resource('resources', ResourceController::class);

    Route::get('/resources/{resource}/check', [ResourceController::class, 'checkNow'])->name('resources.check');
    Route::post('/resources/{resource}/check', [ResourceController::class, 'check']);

    Route::post('/resources/check-all', [ResourceController::class, 'checkAll']);

    // Activity Logs
    Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity_logs');
});
