<?php

namespace App\Console\Commands;

use App\Services\EventLocationResolver;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class BackfillEventCities extends Command
{
    protected $signature = 'events:backfill-cities {--chunk=1000 : Rows per batch}';

    protected $description = 'Resolve nearest city slug for events (for location filtering at scale)';

    public function handle(EventLocationResolver $locations): int
    {
        $chunk = (int) $this->option('chunk');
        $updated = 0;

        DB::table('events')
            ->select(['id', 'latitude', 'longitude'])
            ->orderBy('id')
            ->chunkById($chunk, function ($rows) use ($locations, &$updated): void {
                foreach ($rows as $row) {
                    $slug = $locations->slug(
                        $row->latitude !== null ? (float) $row->latitude : null,
                        $row->longitude !== null ? (float) $row->longitude : null,
                    );

                    DB::table('events')->where('id', $row->id)->update(['city_slug' => $slug]);
                    $updated++;
                }
            }, 'id');

        $this->info("Updated {$updated} events.");

        return self::SUCCESS;
    }
}
