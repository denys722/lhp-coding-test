<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEventAttendeeRequest;
use App\Jobs\SendAttendanceConfirmation;
use App\Models\Event;
use App\Models\EventAttendee;
use Illuminate\Http\RedirectResponse;

class EventAttendeeController extends Controller
{
    public function store(StoreEventAttendeeRequest $request, Event $event): RedirectResponse
    {
        $attendee = EventAttendee::query()->firstOrCreate(
            [
                'event_id' => $event->id,
                'email' => $request->validated('email'),
            ],
            [
                'name' => $request->validated('name'),
            ],
        );

        if ($attendee->wasRecentlyCreated) {
            SendAttendanceConfirmation::dispatch($attendee);
        }

        return back()->with('toast', [
            'type' => 'success',
            'message' => $attendee->wasRecentlyCreated
                ? 'You are on the list! Check your email for confirmation.'
                : 'You are already registered for this event.',
        ]);
    }
}
