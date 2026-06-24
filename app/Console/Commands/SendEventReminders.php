<?php

namespace App\Console\Commands;

use App\Jobs\SendEventReminder;
use App\Models\Event;
use App\Models\EventAttendee;
use Carbon\CarbonInterface;
use Illuminate\Console\Command;
use Illuminate\Support\Collection;

class SendEventReminders extends Command
{
    protected $signature = 'events:send-reminders';

    protected $description = 'Send 3-day and 24-hour reminder emails to event attendees';

    public function handle(): int
    {
        $this->sendWindow('3d', now()->addDays(3), 'reminded_3d_at');
        $this->sendWindow('24h', now()->addDay(), 'reminded_24h_at');

        return self::SUCCESS;
    }

    private function sendWindow(string $window, CarbonInterface $target, string $flag): void
    {
        $from = $target->copy()->subMinutes(30)->timestamp;
        $to = $target->copy()->addMinutes(30)->timestamp;

        $eventIds = Event::query()
            ->where('status', 'published')
            ->whereBetween('created_time', [$from, $to])
            ->pluck('id');

        if ($eventIds->isEmpty()) {
            return;
        }

        EventAttendee::query()
            ->whereIn('event_id', $eventIds)
            ->whereNull($flag)
            ->chunkById(200, function (Collection $attendees) use ($window, $flag): void {
                foreach ($attendees as $attendee) {
                    SendEventReminder::dispatch($attendee, $window);
                    $attendee->forceFill([$flag => now()])->save();
                }
            });
    }
}
