<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CarController;
use App\Http\Middleware\DingGoAuth;
use App\Http\Controllers\SyncController;

Route::get('/', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:10,1')
    ->name('login.submit');

Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');

Route::middleware(DingGoAuth::class)->group(function () {
    Route::get('/cars', [CarController::class, 'index'])
        ->name('cars.index');
    Route::get('/cars/{carId}/quotes', [CarController::class, 'quotes'])
        ->name('cars.quotes');
    Route::get('/cars/{carId}/quotes/page', [CarController::class, 'showQuotes'])
        ->name('cars.quotes.page');
    Route::post('/sync', [SyncController::class, 'sync'])
        ->middleware('throttle:5,1')
        ->name('data.sync');
});
