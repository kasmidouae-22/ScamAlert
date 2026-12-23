
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\TipController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\ScamIntelligenceController;
use App\Http\Controllers\Admin\NotificationController;
use App\Http\Controllers\Admin\ActivityLogController;


// ==========================================
// PAGE D'ACCUEIL
// ==========================================

Route::get('/', function () {
    return view('welcome');
})->name('home');


// ==========================================
// AUTHENTIFICATION
// ==========================================

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');

});


// ==========================================
// DÉCONNEXION
// ==========================================

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware(['auth', 'active'])
    ->name('logout');


// ==========================================
// ADMINISTRATION
// ==========================================

Route::middleware(['auth', 'active', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // DASHBOARD

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::get('/dashboard/export-pdf', [DashboardController::class, 'exportPdf'])
            ->name('dashboard.export-pdf');

        Route::get('/dashboard/export-excel', [DashboardController::class, 'exportExcel'])
            ->name('dashboard.export-excel');


        // NOTIFICATIONS ADMIN

        Route::get('/notifications', [NotificationController::class, 'index'])
            ->name('notifications.index');

        Route::get('/notifications/export', [NotificationController::class, 'export'])
            ->name('notifications.export');

        Route::patch('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])
            ->name('notifications.read-all');

        Route::patch('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])
            ->name('notifications.read');


        // ACTIVITY LOGS

        Route::get('/activity-logs', [ActivityLogController::class, 'index'])
            ->name('activity-logs.index');


        // GESTION DES CONSEILS DE SÉCURITÉ

        Route::resource('tips', TipController::class)
            ->except(['show'])
            ->names('tips');


        // GESTION DES SIGNALEMENTS

        Route::get('/reports', [ReportController::class, 'index'])
            ->name('reports.index');

        Route::get('/reports/{report}', [ReportController::class, 'show'])
            ->name('reports.show');

        Route::post('/reports/{report}/review', [ReportController::class, 'review'])
            ->name('reports.review');


        // SCAM INTELLIGENCE

        Route::get('/intelligence', [ScamIntelligenceController::class, 'index'])
            ->name('intelligence.index');


        // GESTION DES UTILISATEURS

        Route::get('/users', [UserController::class, 'index'])
            ->name('users.index');

        Route::patch('/users/{user}/role', [UserController::class, 'updateRole'])
            ->name('users.update-role');

        Route::patch('/users/{user}/status', [UserController::class, 'toggleStatus'])
            ->name('users.toggle-status');


        // GESTION DES CATÉGORIES

        Route::resource('categories', CategoryController::class)
            ->except(['show'])
            ->names('categories');


        // PARAMÈTRES DE L'ADMINISTRATION

        Route::get('/settings', [SettingController::class, 'index'])
            ->name('settings.index');

    });
