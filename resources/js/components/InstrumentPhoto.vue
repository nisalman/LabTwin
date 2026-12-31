<script setup lang="ts">
import { accentOf } from '@/lib/accent';
import MdIcon from './MdIcon.vue';

withDefaults(defineProps<{ photo: string | null; buildingId?: number; iconSize?: string }>(), { buildingId: undefined, iconSize: '1.5rem' });
</script>

<template>
    <!-- Product photos have a white background; keep it white in the dark theme too. -->
    <span
        :data-accent="accentOf(buildingId)"
        class="grid shrink-0 place-items-center overflow-hidden"
        :class="photo ? 'bg-white' : 'bg-accent-container'">
        <img v-if="photo" :src="photo" alt="" loading="lazy" class="size-full object-contain" />
        <MdIcon v-else name="instrument" :size="iconSize" class="text-on-accent-container" />
    </span>
</template>
