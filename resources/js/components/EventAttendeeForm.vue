<script setup lang="ts">
import { Form } from '@inertiajs/vue3';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';

defineProps<{
    eventId: string;
}>();
</script>

<template>
    <Form
        :action="`/events/${eventId}/attendees`"
        method="post"
        #default="{ errors, processing }"
        class="flex flex-col gap-3 rounded-xl border bg-card p-4"
    >
        <div>
            <h2 class="text-sm font-semibold">Register interest</h2>
            <p class="text-xs text-muted-foreground">We'll email you a confirmation and reminders.</p>
        </div>

        <div class="grid gap-2">
            <Label for="name">Name</Label>
            <Input id="name" name="name" required autocomplete="name" />
            <p v-if="errors.name" class="text-xs text-destructive">{{ errors.name }}</p>
        </div>

        <div class="grid gap-2">
            <Label for="email">Email</Label>
            <Input id="email" name="email" type="email" required autocomplete="email" />
            <p v-if="errors.email" class="text-xs text-destructive">{{ errors.email }}</p>
        </div>

        <Button type="submit" :disabled="processing">
            {{ processing ? 'Saving...' : 'Join attendee list' }}
        </Button>
    </Form>
</template>
