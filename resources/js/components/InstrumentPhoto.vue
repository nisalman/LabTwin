<script setup lang="ts">
import { accentOf } from '@/lib/accent';
import UiIcon from './UiIcon.vue';

withDefaults(defineProps<{ photo: string | null; buildingId?: number; iconSize?: string }>(), { buildingId: undefined, iconSize: '1.25rem' });
</script>

<template>
    <!-- Product photos have a white background; keep it white in the dark theme too. -->
    <span
        :data-accent="accentOf(buildingId)"
        class="grid shrink-0 place-items-center overflow-hidden rounded-md"
        :class="photo ? 'border border-line bg-white' : 'bg-accent-soft'"
    >
        <img v-if="photo" :src="photo" alt="" loading="lazy" class="size-full object-contain" />
        <UiIcon v-else name="instrument" :size="iconSize" class="text-accent-ink" />
    </span>
</template>
