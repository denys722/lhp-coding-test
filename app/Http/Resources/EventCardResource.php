<?php

namespace App\Http\Resources;

use App\Models\Event;
use App\Models\EventImage;
use App\Services\EventLocationResolver;
use App\Services\EventTimeFormatter;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** @mixin Event */
class EventCardResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $locations = app(EventLocationResolver::class);
        $times = app(EventTimeFormatter::class);
        $city = $locations->resolve($this->latitude, $this->longitude);
        $startsAt = $this->startsAt();

        return [
            'id' => $this->id,
            'type' => $this->type,
            'status' => $this->status,
            'title' => $this->title(),
            'description' => $this->description(),
            'venue' => $this->venueName(),
            'location' => [
                'name' => $city['name'],
                'slug' => $city['slug'],
                'latitude' => $this->latitude,
                'longitude' => $this->longitude,
            ],
            'schedule' => $times->format(
                $startsAt,
                $this->latitude,
                $this->longitude,
                $request->input('tz'),
            ),
            'images' => $this->whenLoaded('images', function (): array {
                return $this->images
                    ->map(fn (EventImage $image): array => [
                        'id' => $image->id,
                        'url' => asset($image->path),
                        'sort_order' => $image->sort_order,
                    ])
                    ->values()
                    ->all();
            }, []),
            'attendee_count' => $this->whenCounted('attendees'),
        ];
    }
}
