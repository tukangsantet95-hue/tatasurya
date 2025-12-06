<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PlanetController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Planet Routes (accessible for everyone)
Route::get('/planets', [PlanetController::class, 'index'])->name('planets.index');
Route::get('/planets/{planet}', [PlanetController::class, 'show'])->name('planets.show');
Route::get('/planets-interactive', [PlanetController::class, 'interactive'])->name('planets.interactive');
Route::get('/planets-exploration', function () {
    return view('exploration');
})->middleware(['auth', 'verified'])->name('planets.exploration');
Route::get('/planets-education', function () {
    return view('planets.education');
})->name('planets.education');

Route::get('/dashboard', function () {
    return response()->view('dashboard', [], 200, ['Content-Type' => 'text/html; charset=utf-8']);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
