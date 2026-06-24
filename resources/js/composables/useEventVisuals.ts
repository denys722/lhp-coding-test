import { reactive, ref, computed } from 'vue';
import type { EventCard, VisualFilters } from '@/types/events';

export function useEventVisuals(initialFilters: VisualFilters) {
    const form = reactive({
        city: initialFilters.city ?? '',
        from: initialFilters.from ?? '',
        to: initialFilters.to ?? '',
    });

    const events = ref<EventCard[]>([]);
    const page = ref(0);
    const lastPage = ref<number | null>(null);
    const total = ref<number | null>(null);
    const loading = ref(false);

    const hasMore = computed(() => lastPage.value === null || page.value < lastPage.value);

    const viewerTimezone = Intl.DateTimeFormat().resolvedOptions().timeZone;

    async function loadMore(): Promise<void> {
        if (loading.value || !hasMore.value) {
            return;
        }

        loading.value = true;

        const params = new URLSearchParams({
            page: String(page.value + 1),
            tz: viewerTimezone,
        });

        if (form.city) params.set('city', form.city);
        if (form.from) params.set('from', form.from);
        if (form.to) params.set('to', form.to);

        try {
            const response = await fetch(`/events/visual/data?${params.toString()}`, {
                headers: { Accept: 'application/json' },
            });
            const payload = await response.json();

            events.value.push(...payload.data);
            page.value = payload.current_page;
            lastPage.value = payload.last_page;
            total.value = payload.total;
        } finally {
            loading.value = false;
        }
    }

    function applyFilters(): void {
        events.value = [];
        page.value = 0;
        lastPage.value = null;
        total.value = null;
        void loadMore();
    }

    return {
        form,
        events,
        total,
        loading,
        hasMore,
        viewerTimezone,
        loadMore,
        applyFilters,
    };
}
