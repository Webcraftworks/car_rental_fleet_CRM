<?php

use App\Http\Controllers\Auth\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.store');

    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])
        ->name('password.request');

    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])
        ->name('password.email');
});

Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::get('/dashboard', [\App\Http\Controllers\DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/dashboard/analytics', [\App\Http\Controllers\DashboardController::class, 'analytics'])
        ->name('dashboard.analytics');

     /*
    |--------------------------------------------------------------------------
    | Users
    |--------------------------------------------------------------------------
    */

    Route::get('/users', [UserController::class, 'index'])
        ->name('users.index');

    Route::get('/users/list', [UserController::class, 'list'])
        ->name('users.list');

    Route::get('/users/create', [UserController::class, 'create'])
        ->name('users.create');

    Route::post('/users', [UserController::class, 'store'])
        ->name('users.store');

    Route::get('/users/{user}/edit', [UserController::class, 'edit'])
        ->name('users.edit');

    Route::put('/users/{user}', [UserController::class, 'update'])
        ->name('users.update');

    Route::delete('/users/{user}', [UserController::class, 'destroy'])
        ->name('users.destroy');

    Route::patch('/users/{user}/status', [UserController::class, 'status'])
        ->name('users.status');

    /*
    |--------------------------------------------------------------------------
    | Agreements
    |--------------------------------------------------------------------------
    */

    Route::get('/agreements', [\App\Http\Controllers\AgreementController::class, 'index'])
        ->name('agreements.index');

    Route::get('/agreements/list', [\App\Http\Controllers\AgreementController::class, 'list'])
        ->name('agreements.list');

    Route::get('/agreements/create', [\App\Http\Controllers\AgreementController::class, 'create'])
        ->name('agreements.create');

    Route::get('/agreements/{agreement}', [\App\Http\Controllers\AgreementController::class, 'show'])
        ->name('agreements.show');

    Route::post('/agreements', [\App\Http\Controllers\AgreementController::class, 'store'])
        ->name('agreements.store');

    Route::get('/agreements/{agreement}/edit', [\App\Http\Controllers\AgreementController::class, 'edit'])
        ->name('agreements.edit');

    Route::put('/agreements/{agreement}', [\App\Http\Controllers\AgreementController::class, 'update'])
        ->name('agreements.update');

    Route::delete('/agreements/{agreement}', [\App\Http\Controllers\AgreementController::class, 'destroy'])
        ->name('agreements.destroy');

    Route::patch('/agreements/{agreement}/status', [\App\Http\Controllers\AgreementController::class, 'status'])
        ->name('agreements.status');

    Route::post('/agreements/{agreement}/payments', [\App\Http\Controllers\AgreementPaymentController::class, 'store'])
        ->name('agreements.payments.store');

    /*
    |--------------------------------------------------------------------------
    | Owners
    |--------------------------------------------------------------------------
    */

    Route::get('/owners', [\App\Http\Controllers\OwnerController::class, 'index'])
        ->name('owners.index');

    Route::get('/owners/list', [\App\Http\Controllers\OwnerController::class, 'list'])
        ->name('owners.list');

    Route::get('/owners/create', [\App\Http\Controllers\OwnerController::class, 'create'])
        ->name('owners.create');

    Route::get('/owners/{owner}', [\App\Http\Controllers\OwnerController::class, 'show'])
        ->name('owners.show');

    Route::post('/owners', [\App\Http\Controllers\OwnerController::class, 'store'])
        ->name('owners.store');

    Route::get('/owners/{owner}/edit', [\App\Http\Controllers\OwnerController::class, 'edit'])
        ->name('owners.edit');

    Route::put('/owners/{owner}', [\App\Http\Controllers\OwnerController::class, 'update'])
        ->name('owners.update');

    Route::delete('/owners/{owner}', [\App\Http\Controllers\OwnerController::class, 'destroy'])
        ->name('owners.destroy');

    Route::patch('/owners/{owner}/status', [\App\Http\Controllers\OwnerController::class, 'status'])
        ->name('owners.status');

});
