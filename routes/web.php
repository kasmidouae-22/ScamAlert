<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ReportController;

// Page d'accueil.
Route::get('/', function () {
    return view('welcome');
});

// Routes d'authentification.
Route::middleware('guest')->group(function () {

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);
});

// Déconnexion.
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Routes des signalements.
Route::middleware('auth')->group(function () {

    Route::get('/reports', [ReportController::class, 'index'])
        ->name('reports.index');

    Route::get('/reports/create', [ReportController::class, 'create'])
        ->name('reports.create');

    Route::post('/reports', [ReportController::class, 'store'])
        ->name('reports.store');

    Route::get('/reports/{report}', [ReportController::class, 'show'])
        ->name('reports.show');

    Route::get('/reports/{report}/edit', [ReportController::class, 'edit'])
        ->name('reports.edit');

    Route::put('/reports/{report}', [ReportController::class, 'update'])
        ->name('reports.update');

    Route::delete('/reports/{report}', [ReportController::class, 'destroy'])
        ->name('reports.destroy');

    Route::delete(
        '/reports/{report}/screenshots/{screenshot}',
        [ReportController::class, 'deleteScreenshot']
    )->name('reports.screenshots.destroy');

});
