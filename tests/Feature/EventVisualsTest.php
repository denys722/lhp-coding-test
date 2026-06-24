<?php

use App\Jobs\SendAttendanceConfirmation;
use App\Jobs\SendEventReminder;
use App\Mail\EventAttendanceConfirmed;
use App\Models\Event;
use App\Models\EventAttendee;
use App\Models\EventImage;
use App\Models\User;
use App\Services\EventLocationResolver;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;

uses(RefreshDatabase::class);

it('renders visual pages with filters and cities', function () {
    $this->get(route('events.visual1'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('Events/VisualOne')
            ->has('cities')
            ->has('filters')
        );

    $this->get(route('events.visual2'))
        ->assertOk()
        ->assertInertia(fn ($page) => $page->component('Events/VisualTwo'));
});

it('returns published visual events with images and location', function () {
    $user = User::factory()->create();
    $event = Event::factory()->for($user)->create([
        'status' => 'published',
        'city_slug' => 'new-york',
        'latitude' => 40.7128,
        'longitude' => -74.0060,
        'created_time' => now()->addWeek()->timestamp,
    ]);

    EventImage::query()->create([
        'event_id' => $event->id,
        'path' => 'images/events/placeholder-1.svg',
        'sort_order' => 0,
    ]);

    $this->getJson(route('events.visual.data', ['city' => 'new-york']))
        ->assertOk()
        ->assertJsonPath('total', 1)
        ->assertJsonPath('data.0.id', $event->id)
        ->assertJsonPath('data.0.location.slug', 'new-york')
        ->assertJsonCount(1, 'data.0.images');
});

it('registers an attendee and queues a confirmation email', function () {
    Mail::fake();
    Queue::fake();

    $user = User::factory()->create();
    $event = Event::factory()->for($user)->create(['status' => 'published']);

    $this->post(route('events.attendees.store', $event), [
        'name' => 'Ada Lovelace',
        'email' => 'ada@example.test',
    ])->assertRedirect();

    expect(EventAttendee::query()->count())->toBe(1);
    Queue::assertPushed(SendAttendanceConfirmation::class);
});

it('sends confirmation mail content', function () {
    Mail::fake();

    $user = User::factory()->create();
    $event = Event::factory()->for($user)->create([
        'status' => 'published',
        'latitude' => 40.7128,
        'longitude' => -74.0060,
        'created_time' => now()->addDays(10)->timestamp,
        'payload' => ['name' => 'Synthwave Night', 'description' => 'Neon lights'],
    ]);

    $attendee = EventAttendee::query()->create([
        'event_id' => $event->id,
        'name' => 'Ada',
        'email' => 'ada@example.test',
    ]);

    Mail::to($attendee->email)->send(new EventAttendanceConfirmed($attendee));

    Mail::assertSent(EventAttendanceConfirmed::class, function (EventAttendanceConfirmed $mail) {
        return $mail->hasTo('ada@example.test')
            && str_contains($mail->eventTitle, 'Synthwave Night');
    });
});

it('sends reminder emails for the matching window', function () {
    Mail::fake();
    Queue::fake();

    $user = User::factory()->create();
    $event = Event::factory()->for($user)->create([
        'status' => 'published',
        'created_time' => now()->addDays(3)->timestamp,
    ]);

    $attendee = EventAttendee::query()->create([
        'event_id' => $event->id,
        'name' => 'Grace',
        'email' => 'grace@example.test',
    ]);

    Artisan::call('events:send-reminders');

    Queue::assertPushed(SendEventReminder::class, function (SendEventReminder $job) use ($attendee) {
        return $job->attendee->is($attendee) && $job->window === '3d';
    });
});

it('resolves nearest city from coordinates', function () {
    $resolver = app(EventLocationResolver::class);

    $city = $resolver->resolve(40.7128, -74.0060);

    expect($city['slug'])->toBe('new-york')
        ->and($city['name'])->toContain('New York');
});

it('shows event detail with card resource shape', function () {
    $user = User::factory()->create();
    $event = Event::factory()->for($user)->create([
        'status' => 'published',
        'payload' => ['name' => 'Global Tech Summit', 'description' => 'Builders unite'],
    ]);

    $this->get(route('events.show', $event))
        ->assertOk()
        ->assertInertia(fn ($page) => $page
            ->component('Events/Show')
            ->where('event.id', $event->id)
            ->where('event.title', 'Global Tech Summit')
        );
});
