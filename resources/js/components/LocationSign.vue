<script setup lang="ts">
/** Where an instrument is, in the colour of its building. */
import { accentOf } from '@/lib/accent';
import type { Location } from '@/types';
import UiIcon from './UiIcon.vue';

defineProps<{ location?: Location | null }>();
</script>

<template>
    <div v-if="location" class="flex items-start gap-4" :data-accent="accentOf(location.building?.id)">
        <span class="grid size-12 shrink-0 place-items-center rounded-md bg-accent text-white">
            <UiIcon name="location" size="1.5rem" />
        </span>
        <div class="min-w-0">
            <p class="text-body-lg text-muted">{{ location.building?.name ?? 'Unknown building' }}</p>
            <p class="text-display text-balance wrap-anywhere">{{ location.room?.name ?? 'Unknown room' }}</p>
            <p class="mt-1 text-title-lg font-medium wrap-anywhere">{{ location.place.name }}</p>
        </div>
    </div>
    <div v-else>
        <p class="text-title-lg">No location recorded</p>
        <p class="mt-1 text-body-lg text-muted">Use Move to say where it is.</p>
    </div>
</template>
