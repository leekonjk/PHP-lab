<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CarController;

Route::get('/', function () {
    return view('welcome');
});

// Cars routes
Route::get('/cars', [CarController::class, 'index'])->name('cars.index');
Route::post('/cars', [CarController::class, 'store'])->name('cars.store');
Route::get('/cars/category', [CarController::class, 'getByCategory'])->name('cars.by-category');
