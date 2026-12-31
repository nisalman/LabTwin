<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import type { IconName } from '@/lib/icons';
import MdIcon from './MdIcon.vue';

defineProps<{ icon: IconName; label: string; href?: string; danger?: boolean }>();
</script>

<template>
    <component
        :is="href ? Link : 'button'"
        :href="href"
        :type="href ? undefined : 'button'"
        :aria-label="label"
        :title="label"
        class="state-layer inline-grid size-10 shrink-0 place-items-center rounded-[1.25rem] transition-[border-radius] duration-200 ease-standard active:rounded-sm"
        :class="danger ? 'text-error' : 'text-on-surface-variant'"
    >
        <MdIcon :name="icon" size="1.375rem" />
    </component>
</template>
