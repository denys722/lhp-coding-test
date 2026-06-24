# LHP Coding Test — Event Visuals

Laravel 13 + Vue 3 + Inertia solution for the Event Visuals coding challenge.

## Quick start

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate

# Dev dataset (recommended). Default seed is 1,250,000 events.
SEED_ROWS=5000 php artisan db:seed

npm install
npm run build
```

Run the app (three terminals):

```bash
php artisan serve
npm run dev
php artisan queue:work
```

Open:

- http://localhost:8000/events-visual-1 — card grid
- http://localhost:8000/events-visual-2 — timeline
- http://localhost:8000/events/{id} — detail + attendee registration

## What was built

- Two distinct event browsing layouts with date + city filters
- Local event images (3 placeholders per event)
- Lat/lng → human-readable city via nearest-hub lookup
- Venue local time + viewer timezone display
- Attendee registration with queued confirmation email
- Hourly reminder command (3 days + 24 hours before event)

See [DECISIONS.md](DECISIONS.md) for architecture notes.

## Emails

`.env` uses `MAIL_MAILER=log`. After registering on an event detail page, check:

```bash
tail -f storage/logs/laravel.log
```

Reminders are scheduled hourly:

```bash
php artisan schedule:work
# or manually:
php artisan events:send-reminders
```

## Tests

```bash
composer test
```

## Large dataset

```bash
SEED_ROWS=50000 php artisan migrate:fresh --seed
```

Seeding automatically runs `events:backfill-cities` and `events:attach-images`.
