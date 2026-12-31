<script setup lang="ts">
import type { IconName } from '@/lib/icons';
import MdIcon from './MdIcon.vue';

defineProps<{ icon: IconName; title: string }>();
</script>

<template>
    <div class="flex flex-col items-start gap-3 py-8">
        <MdIcon :name="icon" size="2.5rem" class="text-on-surface-variant" />
        <h2 class="text-title-lg">{{ title }}</h2>
        <div class="flex max-w-prose flex-col items-start gap-4 text-body-lg text-on-surface-variant"><slot /></div>
    </div>
</template>
