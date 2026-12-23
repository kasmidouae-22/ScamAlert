<?php

namespace App\Observers;

use App\Models\Report;
use App\Models\User;
use App\Notifications\AdminNewReportNotification;
use Illuminate\Support\Facades\Notification;

class ReportObserver
{
    /**
     * Handle the Report "created" event.
     */
    public function created(Report $report): void
    {
        // Récupérer tous les administrateurs actifs.
        $admins = User::where('role', 'admin')
            ->where('status', 'active')
            ->get();

        // Envoyer une notification à chaque administrateur.
        Notification::send(
            $admins,
            new AdminNewReportNotification($report)
        );
    }

    /**
     * Handle the Report "updated" event.
     */
    public function updated(Report $report): void
    {
        //
    }

    /**
     * Handle the Report "deleted" event.
     */
    public function deleted(Report $report): void
    {
        //
    }

    /**
     * Handle the Report "restored" event.
     */
    public function restored(Report $report): void
    {
        //
    }

    /**
     * Handle the Report "force deleted" event.
     */
    public function forceDeleted(Report $report): void
    {
        //
    }
}
