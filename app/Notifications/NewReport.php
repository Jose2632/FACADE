<?php

namespace App\Notifications;

use App\Models\Report;
use Illuminate\Notifications\Notification;

class NewReport extends Notification
{
    public function __construct(public Report $report) {}

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            'type' => 'report',
            'report_id' => $this->report->id,
            'message' => 'Nuevo reporte: '.$this->report->reasonLabel(),
            'url' => route('admin.reports.show', $this->report),
        ];
    }
}
