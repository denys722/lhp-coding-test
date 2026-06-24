<?php

namespace App\Services;

use Carbon\Carbon;

class EventTimeFormatter
{
    public function __construct(private readonly EventLocationResolver $locations) {}

    /**
     * @return array{
     *     unix: int|null,
     *     local: string|null,
     *     local_timezone: string,
     *     viewer: string|null,
     *     viewer_timezone: string
     * }
     */
    public function format(?int $unixTimestamp, ?float $latitude, ?float $longitude, ?string $viewerTimezone = null): array
    {
        if ($unixTimestamp === null) {
            return [
                'unix' => null,
                'local' => null,
                'local_timezone' => 'UTC',
                'viewer' => null,
                'viewer_timezone' => $viewerTimezone ?? 'UTC',
            ];
        }

        $city = $this->locations->resolve($latitude, $longitude);
        $viewerTz = $viewerTimezone ?? config('app.timezone', 'UTC');

        $local = Carbon::createFromTimestamp($unixTimestamp, $city['timezone']);
        $viewer = $local->copy()->setTimezone($viewerTz);

        return [
            'unix' => $unixTimestamp,
            'local' => $local->format('D, M j, Y g:i A T'),
            'local_timezone' => $city['timezone'],
            'viewer' => $viewer->format('D, M j, Y g:i A T'),
            'viewer_timezone' => $viewerTz,
        ];
    }
}
