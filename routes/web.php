<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DecisionCaseController;
use App\Http\Controllers\AlternativeController;
use App\Http\Controllers\CriteriaController;
use App\Http\Controllers\ScoreController;
use App\Http\Controllers\CalculationController;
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
    Route::resource('cases', DecisionCaseController::class)->middleware('auth');
    Route::resource('alternatives', AlternativeController::class)
    ->middleware('auth');
    Route::resource('criterias', CriteriaController::class)
    ->middleware('auth');
    Route::resource('scores', ScoreController::class);
    Route::get('/calculation', [CalculationController::class,'index'])->name('calculation.index');
});

require __DIR__.'/auth.php';
