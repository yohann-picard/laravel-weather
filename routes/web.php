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
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete(
        '/profile/favorites/{place}',
        [ProfileController::class, 'destroyFavorite']
    )->name('profile.favorites.destroy');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

Route::prefix('openweather')->name('openweather.')->group(function () {
    Route::get('/', function () {
        return view('openweather');
    })->name('index');

    Route::get('/search', [Openweather::class, 'bothWeather'])
        ->name('search');

    Route::post('/favorite', [Openweather::class, 'toggleFavorite'])
        ->middleware('auth')
        ->name('favorite');

    Route::post('/geo', [Openweather::class, 'geoWeather'])
        ->name('geo');
});

require __DIR__.'/auth.php';