<?php

namespace App\Notifications;

use App\Models\Report;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class AdminNewReportNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Report $report
    ) {
    }

    /**
     * Store the notification in the database.
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Database notification data.
     */
    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'new_report',
            'report_id' => $this->report->id,
            'title' => 'Nouveau signalement',
            'message' => 'Un nouveau signalement a été envoyé : '
                . $this->report->title,
            'risk_level' => $this->report->risk_level,
            'created_at' => now()->toDateTimeString(),
            'url' => route('admin.reports.show', $this->report->id),
        ];
    }
}
