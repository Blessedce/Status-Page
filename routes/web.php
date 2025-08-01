<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ResourceController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\ActivityLogController;

Auth::routes();
Route::middleware(['auth'])->group(function () {

    Route::get('/', [DashboardController::class, 'index'])->name('home'); // Or whatever your main dashboard route is
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/{type}', [DashboardController::class, 'type'])->name('dashboard.type');

    // Settings routes
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings');
    Route::post('/settings/update', [SettingsController::class, 'update'])->name('settings.update');
    Route::post('/settings/emails', [SettingsController::class, 'storeEmail'])->name('settings.emails.store');
    Route::delete('/settings/emails/{email}', [SettingsController::class, 'destroyEmail'])->name('settings.emails.destroy');
    Route::post('/settings/users', [SettingsController::class, 'storeUser'])->name('settings.users.store');
    Route::get('/settings/users/{user}/edit', [SettingsController::class, 'editUser'])->name('settings.users.edit');
    Route::put('/settings/users/{user}', [SettingsController::class, 'updateUser'])->name('settings.users.update');
    Route::delete('/settings/users/{user}', [SettingsController::class, 'destroyUser'])->name('settings.users.destroy');

    // Resource routes
    Route::resource('resources', ResourceController::class);
    Route::get('/resources/{resource}/check', [ResourceController::class, 'checkNow'])->name('resources.check');
    Route::post('/resources/{resource}/check', [ResourceController::class, 'check']);
    Route::post('/resources/check-all', [ResourceController::class, 'checkAll']);
     Route::post('/resources/check-all', [ResourceController::class, 'checkAll']);
    Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity_logs');
});


// login routes
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');


Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});
