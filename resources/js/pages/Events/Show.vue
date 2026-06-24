<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { Calendar, MapPin, Users } from '@lucide/vue';
import EventAttendeeForm from '@/components/EventAttendeeForm.vue';
import { Badge } from '@/components/ui/badge';
import type { EventCard } from '@/types/events';

defineProps<{
    event: EventCard;
}>();
</script>

<template>
    <Head :title="event.title" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <Link href="/events" class="text-sm text-primary hover:underline">← Back to events</Link>

        <div class="grid gap-6 lg:grid-cols-[1.4fr_1fr]">
            <section class="flex flex-col gap-4">
                <div class="flex flex-wrap gap-2">
                    <Badge>{{ event.type }}</Badge>
                    <Badge variant="secondary">{{ event.status }}</Badge>
                    <Badge v-if="event.attendee_count !== undefined" variant="outline" class="gap-1">
                        <Users class="size-3.5" />
                        {{ event.attendee_count }} attending
                    </Badge>
                </div>

                <h1 class="text-3xl font-semibold tracking-tight">{{ event.title }}</h1>
                <p class="text-muted-foreground">{{ event.description }}</p>

                <div class="flex flex-col gap-2 text-sm">
                    <span class="inline-flex items-center gap-2">
                        <MapPin class="size-4 text-primary" />
                        {{ event.location.name }}
                        <span v-if="event.venue">· {{ event.venue }}</span>
                    </span>
                    <span class="inline-flex items-center gap-2">
                        <Calendar class="size-4 text-primary" />
                        {{ event.schedule.viewer ?? event.schedule.local }}
                    </span>
                    <p class="text-xs text-muted-foreground">
                        Local venue time: {{ event.schedule.local }} ({{ event.schedule.local_timezone }})
                    </p>
                </div>

                <div v-if="event.images.length" class="grid gap-3 sm:grid-cols-3">
                    <img
                        v-for="image in event.images"
                        :key="image.id"
                        :src="image.url"
                        :alt="`${event.title} photo ${image.sort_order + 1}`"
                        class="aspect-[4/3] rounded-xl border object-cover"
                    />
                </div>
            </section>

            <aside class="lg:sticky lg:top-6 lg:self-start">
                <EventAttendeeForm :event-id="event.id" />
            </aside>
        </div>
    </div>
</template>
