<?php

use App\Http\Controllers\Openweather;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::prefix('openweather')->name('openweather.')->group(function () {
    Route::get('/', function () {
        return view('openweather');
    })->name('index');
    Route::post('/search', [Openweather::class, 'forecastWeather'])
        ->name('search');
    Route::post('/geo', [Openweather::class, 'geoWeather'])
        ->name('geo');
    Route::post('/both', [Openweather::class, 'bothWeather'])
        ->name('both');
});

require __DIR__.'/auth.php';