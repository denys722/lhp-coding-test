<?php

namespace App\Mail;

use App\Models\EventAttendee;
use App\Services\EventLocationResolver;
use App\Services\EventTimeFormatter;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class EventReminder extends Mailable
{
    use Queueable, SerializesModels;

    public string $eventTitle;

    public string $locationName;

    public string $startsAtLocal;

    public function __construct(
        public EventAttendee $attendee,
        public string $windowLabel,
    ) {
        $attendee->loadMissing('event');
        $event = $attendee->event;
        $locations = app(EventLocationResolver::class);
        $times = app(EventTimeFormatter::class);

        $this->eventTitle = $event->title();
        $this->locationName = $locations->resolve($event->latitude, $event->longitude)['name'];
        $schedule = $times->format($event->startsAt(), $event->latitude, $event->longitude);
        $this->startsAtLocal = $schedule['local'] ?? 'TBA';
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: "Reminder ({$this->windowLabel}): {$this->eventTitle}",
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.events.reminder',
            with: [
                'attendee' => $this->attendee,
                'eventTitle' => $this->eventTitle,
                'locationName' => $this->locationName,
                'startsAtLocal' => $this->startsAtLocal,
                'windowLabel' => $this->windowLabel,
            ],
        );
    }
}
