<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import type { IconName } from '@/lib/icons';
import UiIcon from './UiIcon.vue';

defineProps<{ icon: IconName; label: string; href?: string; outlined?: boolean }>();
</script>

<template>
    <component
        :is="href ? Link : 'button'"
        :href="href"
        :type="href ? undefined : 'button'"
        :aria-label="label"
        :title="label"
        class="inline-grid size-8 shrink-0 place-items-center rounded-md text-muted transition-colors duration-150 hover:bg-subtle hover:text-ink pointer-coarse:size-11"
        :class="outlined && 'border border-line bg-card'"
    >
        <UiIcon :name="icon" size="1.125rem" />
    </component>
</template>
