export interface EventImage {
    id: number;
    url: string;
    sort_order: number;
}

export interface EventSchedule {
    unix: number | null;
    local: string | null;
    local_timezone: string;
    viewer: string | null;
    viewer_timezone: string;
}

export interface EventCard {
    id: string;
    type: string;
    status: string;
    title: string;
    description: string;
    venue: string;
    location: {
        name: string;
        slug: string;
        latitude: number | null;
        longitude: number | null;
    };
    schedule: EventSchedule;
    images: EventImage[];
    attendee_count?: number;
}

export interface CityOption {
    name: string;
    slug: string;
}

export interface VisualFilters {
    city: string | null;
    from: string | null;
    to: string | null;
}
