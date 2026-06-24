# Decisions

## Layouts

- **Visual 1** — responsive card grid with hover motion and infinite scroll.
- **Visual 2** — vertical timeline grouped by month/day label, horizontal media + copy rows.

Both share the same JSON endpoint (`/events/visual/data`) and filters, but present data differently.

## Location

Events only store latitude/longitude. The seeder jitters coordinates around known city anchors, so I added `config/cities.php` with the same hub list and resolve the nearest city via haversine distance.

`city_slug` is denormalized onto `events` (backfill command) so location filtering uses an indexed column at scale instead of computing distance per row at query time.

## Timezones

Each city carries an IANA timezone. API responses include:

- **local** — time at the venue city
- **viewer** — same instant in the browser timezone (passed as `tz`)

The detail page shows both for clarity.

## Images

Three local SVG placeholders live in `public/images/events/`. `events:attach-images` inserts three `event_images` rows per event reusing those paths.

## Attendees & email

- Registration is open (no auth) on the event detail page.
- Confirmation is sent via a queued job + mailable.
- `events:send-reminders` runs hourly (scheduler) and sends 3-day and 24-hour reminders using a ±30 minute window around the target offset.
- Reminder timestamps on `event_attendees` prevent duplicates.

## Performance notes

Indexes on `created_time`, `city_slug`, and `(status, city_slug)`. Visual queries always paginate (24/page) and only load `published` events.

For large local datasets after seeding:

```bash
php artisan events:backfill-cities
php artisan events:attach-images
```

Use `SEED_ROWS=5000` for development; the default 1.25M row seed is supported via indexed filters and pagination.
