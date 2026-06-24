<?php

namespace App\Services;

class EventLocationResolver
{
    /** @var list<array{name: string, slug: string, lat: float, lng: float, timezone: string}>|null */
    private static ?array $cities = null;

    /**
     * @return array{name: string, slug: string, lat: float, lng: float, timezone: string}
     */
    public function resolve(?float $latitude, ?float $longitude): array
    {
        if ($latitude === null || $longitude === null) {
            return $this->unknownCity();
        }

        $nearest = null;
        $bestDistance = PHP_FLOAT_MAX;

        foreach ($this->cities() as $city) {
            $distance = $this->haversineKm($latitude, $longitude, $city['lat'], $city['lng']);

            if ($distance < $bestDistance) {
                $bestDistance = $distance;
                $nearest = $city;
            }
        }

        return $nearest ?? $this->unknownCity();
    }

    public function slug(?float $latitude, ?float $longitude): string
    {
        return $this->resolve($latitude, $longitude)['slug'];
    }

    /**
     * @return list<array{name: string, slug: string}>
     */
    public function cityOptions(): array
    {
        return array_map(
            fn (array $city): array => ['name' => $city['name'], 'slug' => $city['slug']],
            $this->cities(),
        );
    }

    /**
     * @return list<array{name: string, slug: string, lat: float, lng: float, timezone: string}>
     */
    private function cities(): array
    {
        if (self::$cities === null) {
            /** @var list<array{name: string, slug: string, lat: float, lng: float, timezone: string}> $configured */
            $configured = config('cities', []);
            self::$cities = $configured;
        }

        return self::$cities;
    }

    /**
     * @return array{name: string, slug: string, lat: float, lng: float, timezone: string}
     */
    private function unknownCity(): array
    {
        return [
            'name' => 'Unknown location',
            'slug' => 'unknown',
            'lat' => 0.0,
            'lng' => 0.0,
            'timezone' => 'UTC',
        ];
    }

    private function haversineKm(float $lat1, float $lng1, float $lat2, float $lng2): float
    {
        $earthRadius = 6371;
        $dLat = deg2rad($lat2 - $lat1);
        $dLng = deg2rad($lng2 - $lng1);
        $a = sin($dLat / 2) ** 2
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLng / 2) ** 2;

        return $earthRadius * 2 * atan2(sqrt($a), sqrt(1 - $a));
    }
}
