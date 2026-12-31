<script setup lang="ts">
/** Where an instrument is, set like the sign next to a lab door. */
import { accentOf } from '@/lib/accent';
import type { Location } from '@/types';

defineProps<{ location?: Location | null }>();
</script>

<template>
    <div class="sign rounded-lg" :data-accent="accentOf(location?.building?.id)">
        <div v-if="location" class="px-6 py-5">
            <p class="text-title">{{ location.building?.name ?? 'Unknown building' }}</p>
            <p class="mt-1 text-headline-sm text-balance sm:text-headline">{{ location.room?.name ?? 'Unknown room' }}</p>
            <p class="mt-4 border-t border-white/40 pt-3 text-title-lg">{{ location.place.name }}</p>
        </div>
        <div v-else class="px-6 py-5">
            <p class="text-headline-sm">No location recorded</p>
            <p class="mt-1 text-body">Use Move to say where it is.</p>
        </div>
    </div>
</template>
