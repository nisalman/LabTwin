<script setup lang="ts">
import type { IconName } from '@/lib/icons';
import UiIcon from './UiIcon.vue';

defineProps<{ icon: IconName; title: string }>();
</script>

<template>
    <div class="flex flex-col items-start gap-2 py-6">
        <span class="mb-1 grid size-11 place-items-center rounded-md bg-subtle text-muted"><UiIcon :name="icon" size="1.5rem" /></span>
        <h2 class="text-title-lg">{{ title }}</h2>
        <div class="flex max-w-prose flex-col items-start gap-4 text-body-lg text-muted"><slot /></div>
    </div>
</template>
