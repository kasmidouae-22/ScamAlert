
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\TipController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\SettingController;

// Page d'accueil.
Route::get('/', function () {
    return view('welcome');
});

// Route pour afficher le tableau de bord administrateur.
Route::get('/admin/dashboard', [DashboardController::class, 'index'])
    ->name('admin.dashboard');

// Route pour exporter les statistiques en PDF.
Route::get('/admin/dashboard/export-pdf', [DashboardController::class, 'exportPdf'])
    ->name('admin.dashboard.export-pdf');

// Route pour exporter les statistiques en Excel.
Route::get('/admin/dashboard/export-excel', [DashboardController::class, 'exportExcel'])
    ->name('admin.dashboard.export-excel');

// Routes pour la gestion des conseils de sécurité.
Route::resource('admin/tips', TipController::class)
    ->except(['show'])
    ->names('admin.tips');

// Routes pour la gestion des signalements.
Route::get('/admin/reports', [ReportController::class, 'index'])
    ->name('admin.reports.index');

// Route pour afficher les détails d'un signalement.
Route::get('/admin/reports/{report}', [ReportController::class, 'show'])
    ->name('admin.reports.show');

// Route pour afficher la liste des utilisateurs.
Route::get('/admin/users', [UserController::class, 'index'])
    ->name('admin.users.index');

// Routes pour la gestion des catégories.
Route::resource('admin/categories', CategoryController::class)
    ->except(['show'])
    ->names('admin.categories');

// Route pour afficher les paramètres de l'administration.
Route::get('/admin/settings', [SettingController::class, 'index'])
    ->name('admin.settings.index');
