<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { MapPin, Calendar } from '@lucide/vue';
import { Badge } from '@/components/ui/badge';
import type { EventCard } from '@/types/events';

defineProps<{
    event: EventCard;
    index?: number;
}>();
</script>

<template>
    <article
        class="group overflow-hidden rounded-2xl border bg-card shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg"
        :style="{ animationDelay: `${(index ?? 0) * 40}ms` }"
    >
        <div class="relative aspect-[16/10] overflow-hidden bg-muted">
            <img
                v-if="event.images[0]"
                :src="event.images[0].url"
                :alt="event.title"
                class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
            />
            <div class="absolute left-3 top-3 flex gap-2">
                <Badge>{{ event.type }}</Badge>
                <Badge variant="secondary">{{ event.status }}</Badge>
            </div>
        </div>

        <div class="flex flex-col gap-3 p-4">
            <h2 class="text-lg font-semibold leading-tight">{{ event.title }}</h2>
            <p class="line-clamp-2 text-sm text-muted-foreground">{{ event.description }}</p>

            <div class="flex flex-col gap-1 text-sm text-muted-foreground">
                <span class="inline-flex items-center gap-2">
                    <MapPin class="size-4 shrink-0" />
                    {{ event.location.name }}
                    <span v-if="event.venue" class="text-xs">· {{ event.venue }}</span>
                </span>
                <span class="inline-flex items-center gap-2">
                    <Calendar class="size-4 shrink-0" />
                    {{ event.schedule.viewer ?? event.schedule.local }}
                </span>
            </div>

            <Link
                :href="`/events/${event.id}`"
                class="text-sm font-medium text-primary transition hover:underline"
            >
                View details →
            </Link>
        </div>
    </article>
</template>
