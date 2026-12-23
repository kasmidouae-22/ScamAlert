<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ReportController as UserReportController;

use App\Http\Controllers\Admin\TipController;
use App\Http\Controllers\Admin\ReportController as AdminReportController;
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

    // Inscription utilisateur.
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.submit');

    // Connexion utilisateur et administrateur.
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
// ESPACE UTILISATEUR
// ==========================================

Route::middleware(['auth', 'active'])->group(function () {

    // Afficher les signalements de l'utilisateur.
    Route::get('/reports', [UserReportController::class, 'index'])
        ->name('reports.index');

    // Créer un signalement.
    Route::get('/reports/create', [UserReportController::class, 'create'])
        ->name('reports.create');

    Route::post('/reports', [UserReportController::class, 'store'])
        ->name('reports.store');

    // Consulter un signalement.
    Route::get('/reports/{report}', [UserReportController::class, 'show'])
        ->name('reports.show');

    // Modifier un signalement.
    Route::get('/reports/{report}/edit', [UserReportController::class, 'edit'])
        ->name('reports.edit');

    Route::put('/reports/{report}', [UserReportController::class, 'update'])
        ->name('reports.update');

    // Supprimer un signalement.
    Route::delete('/reports/{report}', [UserReportController::class, 'destroy'])
        ->name('reports.destroy');

    // Supprimer une capture d'écran.
    Route::delete(
        '/reports/{report}/screenshots/{screenshot}',
        [UserReportController::class, 'deleteScreenshot']
    )->name('reports.screenshots.destroy');

});


// ==========================================
// ESPACE ADMINISTRATEUR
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

        Route::get('/reports', [AdminReportController::class, 'index'])
            ->name('reports.index');

        Route::get('/reports/{report}', [AdminReportController::class, 'show'])
            ->name('reports.show');

        Route::post('/reports/{report}/review', [AdminReportController::class, 'review'])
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
