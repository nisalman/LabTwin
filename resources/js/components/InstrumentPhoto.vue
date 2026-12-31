<script setup lang="ts">
import MdIcon from './MdIcon.vue';

withDefaults(defineProps<{ photo: string | null; iconSize?: string }>(), { iconSize: '1.5rem' });
</script>

<template>
    <!-- Product photos have a white background; keep it white in the dark theme too. -->
    <span class="grid shrink-0 place-items-center overflow-hidden" :class="photo ? 'bg-white' : 'bg-secondary-container'">
        <img v-if="photo" :src="photo" alt="" loading="lazy" class="size-full object-contain" />
        <MdIcon v-else name="instrument" :size="iconSize" class="text-on-secondary-container" />
    </span>
</template>
