<?php

namespace App\Http\Controllers;

use App\Http\Resources\EventCardResource;
use App\Models\Event;
use App\Services\EventLocationResolver;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class EventVisualController extends Controller
{
    public function __construct(private readonly EventLocationResolver $locations) {}

    public function visualOne(Request $request): Response
    {
        return Inertia::render('Events/VisualOne', $this->pageProps($request));
    }

    public function visualTwo(Request $request): Response
    {
        return Inertia::render('Events/VisualTwo', $this->pageProps($request));
    }

    public function data(Request $request): JsonResponse
    {
        $events = $this->filteredQuery($request)
            ->with(['images'])
            ->withCount('attendees')
            ->orderBy('created_time')
            ->paginate(24)
            ->withQueryString();

        return response()->json([
            'data' => EventCardResource::collection($events)->resolve(),
            'current_page' => $events->currentPage(),
            'last_page' => $events->lastPage(),
            'total' => $events->total(),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function pageProps(Request $request): array
    {
        return [
            'filters' => [
                'city' => $request->string('city')->toString() ?: null,
                'from' => $request->input('from'),
                'to' => $request->input('to'),
            ],
            'cities' => $this->locations->cityOptions(),
        ];
    }

    /** @return Builder<Event> */
    private function filteredQuery(Request $request): Builder
    {
        return Event::query()
            ->where('status', 'published')
            ->when(
                $request->filled('city'),
                fn (Builder $query) => $query->where('city_slug', $request->string('city')->toString()),
            )
            ->when(
                $request->filled('from'),
                fn (Builder $query) => $query->where('created_time', '>=', strtotime($request->string('from')->toString())),
            )
            ->when(
                $request->filled('to'),
                fn (Builder $query) => $query->where('created_time', '<=', strtotime($request->string('to')->toString().' 23:59:59')),
            );
    }
}
