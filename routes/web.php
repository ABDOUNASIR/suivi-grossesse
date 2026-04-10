<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DailyLogController;
use App\Http\Controllers\KickSessionController;
use App\Http\Controllers\ContractionSessionController;
use App\Http\Controllers\ChecklistController;
use App\Http\Controllers\PregnancyController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check() ? redirect('/dashboard') : view('welcome');
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    // Journal quotidien
    Route::get('/journal/{date?}', [DailyLogController::class, 'edit'])
        ->middleware('verified')
        ->name('journal.edit');

    Route::post('/journal/{date?}', [DailyLogController::class, 'update'])
        ->middleware('verified')
        ->name('journal.update');

    // Compteur de coups de pied
    Route::get('/kicks', [KickSessionController::class, 'show'])
        ->middleware('verified')
        ->name('kicks.show');
    Route::post('/kicks/start', [KickSessionController::class, 'start'])
        ->middleware('verified')
        ->name('kicks.start');
    Route::post('/kicks/increment', [KickSessionController::class, 'increment'])
        ->middleware('verified')
        ->name('kicks.increment');
    Route::post('/kicks/end', [KickSessionController::class, 'end'])
        ->middleware('verified')
        ->name('kicks.end');

    // Chronomètre de contractions
    Route::get('/contractions', [ContractionSessionController::class, 'show'])
        ->middleware('verified')
        ->name('contractions.show');
    Route::post('/contractions/start', [ContractionSessionController::class, 'start'])
        ->middleware('verified')
        ->name('contractions.start');
    Route::post('/contractions/record', [ContractionSessionController::class, 'record'])
        ->middleware('verified')
        ->name('contractions.record');
    Route::post('/contractions/end', [ContractionSessionController::class, 'end'])
        ->middleware('verified')
        ->name('contractions.end');

    // Check-lists maternité
    Route::get('/checklists', [ChecklistController::class, 'index'])
        ->middleware('verified')
        ->name('checklists.index');
    Route::post('/checklists/{item}/toggle', [ChecklistController::class, 'toggle'])
        ->middleware('verified')
        ->name('checklists.toggle');

    Route::get('/pregnancy', [PregnancyController::class, 'edit'])
        ->middleware('verified')
        ->name('pregnancy.edit');

    Route::post('/pregnancy', [PregnancyController::class, 'update'])
        ->middleware('verified')
        ->name('pregnancy.update');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    //
    Route::post('/checklists/update', [ChecklistController::class, 'update'])->name('checklists.update');
});

require __DIR__.'/auth.php';
