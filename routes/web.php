<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DecisionCaseController;
use App\Http\Controllers\AlternativeController;
use App\Http\Controllers\CriteriaController;
use App\Http\Controllers\ScoreController;
use App\Http\Controllers\CalculationController;
use App\Http\Controllers\RankingController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

use App\Models\DecisionCase;
use App\Models\Alternative;
use App\Models\Criteria;
use App\Models\Score;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {

    $jumlahKasus = DecisionCase::count();

    $jumlahAlternatif = Alternative::count();

    $jumlahKriteria = Criteria::count();

    $jumlahPenilaian = Score::count();

    return view(
        'dashboard',
        compact(
            'jumlahKasus',
            'jumlahAlternatif',
            'jumlahKriteria',
            'jumlahPenilaian'
        )
    );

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
    Route::get('/ranking', [RankingController::class, 'index'])
    ->name('ranking');
    Route::get('/report', [ReportController::class, 'index'])
    ->name('report');
    Route::get('/report/pdf', [ReportController::class, 'pdf'])
    ->name('report.pdf');
});

require __DIR__.'/auth.php';
