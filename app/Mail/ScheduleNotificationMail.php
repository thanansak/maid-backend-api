<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\ScheduleNotification;

class ScheduleNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public ScheduleNotification $schedule,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "แจ้งเตือนนัดหมาย: {$this->schedule->title}",
        );
    }

    public function content(): Content
    {
        $siteTitle = \App\Models\Setting::where('key', 'site_title')->value('value')
            ?? config('app.name');

        return new Content(
            view: 'mail.schedule-notification',
            with: [
                'schedule'  => $this->schedule,
                'siteTitle' => $siteTitle,
            ],
        );
    }
}
