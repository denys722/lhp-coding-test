<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { Calendar, MapPin } from '@lucide/vue';
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';
import { Badge } from '@/components/ui/badge';
import { Button } from '@/components/ui/button';
import { useEventVisuals } from '@/composables/useEventVisuals';
import type { CityOption, EventCard, VisualFilters } from '@/types/events';

const props = defineProps<{
    filters: VisualFilters;
    cities: CityOption[];
}>();

const { form, events, total, loading, hasMore, loadMore, applyFilters } = useEventVisuals(props.filters);

const sentinel = ref<HTMLElement | null>(null);
let observer: IntersectionObserver | null = null;

const grouped = computed(() => {
    const groups = new Map<string, EventCard[]>();

    for (const event of events.value) {
        const key = event.schedule.viewer?.slice(0, 12) ?? event.schedule.local?.slice(0, 12) ?? 'Unknown date';
        const bucket = groups.get(key) ?? [];
        bucket.push(event);
        groups.set(key, bucket);
    }

    return [...groups.entries()];
});

onMounted(() => {
    observer = new IntersectionObserver(
        (entries) => {
            if (entries[0]?.isIntersecting) {
                void loadMore();
            }
        },
        { rootMargin: '300px' },
    );

    if (sentinel.value) {
        observer.observe(sentinel.value);
    }

    void loadMore();
});

onBeforeUnmount(() => observer?.disconnect());
</script>

<template>
    <Head title="Events Visual 2" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <div class="flex flex-col gap-2">
            <h1 class="text-2xl font-semibold tracking-tight">Event Visuals — Timeline</h1>
            <p class="text-sm text-muted-foreground">
                Chronological river view with your local timezone.
                {{ total !== null ? `${total.toLocaleString()} events` : 'loading…' }}
            </p>
        </div>

        <form class="flex flex-wrap items-end gap-3 rounded-xl border bg-muted/20 p-4" @submit.prevent="applyFilters">
            <div class="flex min-w-[180px] flex-col gap-1">
                <label class="text-xs font-medium text-muted-foreground" for="city2">Location</label>
                <select
                    id="city2"
                    v-model="form.city"
                    class="h-10 rounded-md border border-input bg-background px-3 text-sm"
                >
                    <option value="">All cities</option>
                    <option v-for="city in cities" :key="city.slug" :value="city.slug">{{ city.name }}</option>
                </select>
            </div>
            <div class="flex flex-col gap-1">
                <label class="text-xs font-medium text-muted-foreground" for="from2">From</label>
                <input id="from2" v-model="form.from" type="date" class="h-10 rounded-md border border-input bg-background px-3 text-sm" />
            </div>
            <div class="flex flex-col gap-1">
                <label class="text-xs font-medium text-muted-foreground" for="to2">To</label>
                <input id="to2" v-model="form.to" type="date" class="h-10 rounded-md border border-input bg-background px-3 text-sm" />
            </div>
            <Button type="submit">Filter timeline</Button>
        </form>

        <div v-if="grouped.length" class="relative space-y-10 pl-6 before:absolute before:bottom-0 before:left-[11px] before:top-2 before:w-px before:bg-border">
            <section v-for="[label, bucket] in grouped" :key="label" class="space-y-4">
                <div class="relative -ml-6 flex items-center gap-3">
                    <span class="relative z-10 size-3 rounded-full bg-primary ring-4 ring-background" />
                    <h2 class="text-sm font-semibold uppercase tracking-wide text-muted-foreground">{{ label }}</h2>
                </div>

                <div class="space-y-4">
                    <article
                        v-for="event in bucket"
                        :key="event.id"
                        class="ml-2 overflow-hidden rounded-2xl border bg-card transition duration-300 hover:border-primary/40 hover:shadow-md"
                    >
                        <div class="grid gap-4 md:grid-cols-[220px_1fr]">
                            <div class="relative min-h-[140px] bg-muted">
                                <img
                                    v-if="event.images[1] ?? event.images[0]"
                                    :src="(event.images[1] ?? event.images[0]).url"
                                    :alt="event.title"
                                    class="h-full w-full object-cover"
                                />
                            </div>
                            <div class="flex flex-col gap-2 p-4">
                                <div class="flex flex-wrap items-center gap-2">
                                    <Badge variant="outline">{{ event.type }}</Badge>
                                    <span class="text-xs text-muted-foreground">{{ event.status }}</span>
                                </div>
                                <h3 class="text-lg font-semibold">{{ event.title }}</h3>
                                <p class="line-clamp-2 text-sm text-muted-foreground">{{ event.description }}</p>
                                <div class="mt-auto flex flex-wrap gap-4 text-sm text-muted-foreground">
                                    <span class="inline-flex items-center gap-1.5">
                                        <MapPin class="size-4" /> {{ event.location.name }}
                                    </span>
                                    <span class="inline-flex items-center gap-1.5">
                                        <Calendar class="size-4" /> {{ event.schedule.viewer ?? event.schedule.local }}
                                    </span>
                                </div>
                                <Link :href="`/events/${event.id}`" class="text-sm font-medium text-primary hover:underline">
                                    Details & registration
                                </Link>
                            </div>
                        </div>
                    </article>
                </div>
            </section>
        </div>

        <p v-else-if="!loading" class="rounded-xl border border-dashed p-10 text-center text-sm text-muted-foreground">
            No events in this timeline window.
        </p>

        <div ref="sentinel" />
        <p v-if="loading" class="text-center text-sm text-muted-foreground">Loading timeline…</p>
    </div>
</template>
