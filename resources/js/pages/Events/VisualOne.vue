<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';
import EventVisualCard from '@/components/EventVisualCard.vue';
import { Button } from '@/components/ui/button';
import { useEventVisuals } from '@/composables/useEventVisuals';
import type { CityOption, VisualFilters } from '@/types/events';

const props = defineProps<{
    filters: VisualFilters;
    cities: CityOption[];
}>();

const { form, events, total, loading, hasMore, loadMore, applyFilters } = useEventVisuals(props.filters);

const sentinel = ref<HTMLElement | null>(null);
let observer: IntersectionObserver | null = null;

const cityLabel = computed(() => {
    if (!form.city) return 'All cities';
    return props.cities.find((c) => c.slug === form.city)?.name ?? form.city;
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
    <Head title="Events Visual 1" />

    <div class="flex flex-col gap-6 p-4 md:p-6">
        <div class="flex flex-col gap-2">
            <h1 class="text-2xl font-semibold tracking-tight">Event Visuals — Card Grid</h1>
            <p class="text-sm text-muted-foreground">
                Browse published concerts and gatherings. Showing {{ cityLabel }} —
                {{ total !== null ? `${total.toLocaleString()} events` : 'loading…' }}
            </p>
        </div>

        <form class="grid gap-3 rounded-xl border bg-muted/30 p-4 md:grid-cols-4 md:items-end" @submit.prevent="applyFilters">
            <div class="flex flex-col gap-1">
                <label class="text-xs font-medium text-muted-foreground" for="city">Location</label>
                <select
                    id="city"
                    v-model="form.city"
                    class="h-10 rounded-md border border-input bg-background px-3 text-sm"
                >
                    <option value="">All cities</option>
                    <option v-for="city in cities" :key="city.slug" :value="city.slug">{{ city.name }}</option>
                </select>
            </div>
            <div class="flex flex-col gap-1">
                <label class="text-xs font-medium text-muted-foreground" for="from">From</label>
                <input id="from" v-model="form.from" type="date" class="h-10 rounded-md border border-input bg-background px-3 text-sm" />
            </div>
            <div class="flex flex-col gap-1">
                <label class="text-xs font-medium text-muted-foreground" for="to">To</label>
                <input id="to" v-model="form.to" type="date" class="h-10 rounded-md border border-input bg-background px-3 text-sm" />
            </div>
            <Button type="submit" class="h-10">Apply filters</Button>
        </form>

        <div
            v-if="events.length"
            class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3 [&>article]:animate-in [&>article]:fade-in [&>article]:slide-in-from-bottom-4"
        >
            <EventVisualCard v-for="(event, index) in events" :key="event.id" :event="event" :index="index" />
        </div>

        <p v-else-if="!loading" class="rounded-xl border border-dashed p-10 text-center text-sm text-muted-foreground">
            No published events match these filters.
        </p>

        <div ref="sentinel" class="h-4" />
        <p v-if="loading" class="text-center text-sm text-muted-foreground">Loading more events…</p>
        <p v-else-if="events.length && !hasMore" class="text-center text-xs text-muted-foreground">End of results</p>
    </div>
</template>
