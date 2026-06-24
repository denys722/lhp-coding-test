<?php

namespace App\Jobs;

use App\Mail\EventAttendanceConfirmed;
use App\Models\EventAttendee;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class SendAttendanceConfirmation implements ShouldQueue
{
    use Queueable;

    public function __construct(public EventAttendee $attendee) {}

    public function handle(): void
    {
        $this->attendee->loadMissing('event');

        Mail::to($this->attendee->email)->send(new EventAttendanceConfirmed($this->attendee));
    }
}
