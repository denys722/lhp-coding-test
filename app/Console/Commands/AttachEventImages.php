<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class AttachEventImages extends Command
{
    protected $signature = 'events:attach-images {--chunk=500 : Events per batch}';

    protected $description = 'Attach local placeholder images to events (2+ per event)';

    /** @var list<string> */
    private const PLACEHOLDERS = [
        'images/events/placeholder-1.svg',
        'images/events/placeholder-2.svg',
        'images/events/placeholder-3.svg',
    ];

    public function handle(): int
    {
        $chunk = (int) $this->option('chunk');
        $attached = 0;
        $now = now();

        DB::table('events')
            ->select('id')
            ->whereNotExists(function ($query): void {
                $query->select(DB::raw(1))
                    ->from('event_images')
                    ->whereColumn('event_images.event_id', 'events.id');
            })
            ->orderBy('id')
            ->chunkById($chunk, function ($events) use (&$attached, $now): void {
                $rows = [];

                foreach ($events as $event) {
                    foreach (self::PLACEHOLDERS as $index => $path) {
                        $rows[] = [
                            'event_id' => $event->id,
                            'path' => $path,
                            'sort_order' => $index,
                            'created_at' => $now,
                            'updated_at' => $now,
                        ];
                    }
                }

                if ($rows !== []) {
                    foreach (array_chunk($rows, 1000) as $batch) {
                        DB::table('event_images')->insert($batch);
                    }
                    $attached += count($events);
                }
            }, 'id');

        $this->info("Attached images to {$attached} events.");

        return self::SUCCESS;
    }
}
