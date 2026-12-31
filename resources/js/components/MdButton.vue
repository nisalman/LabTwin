<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import type { IconName } from '@/lib/icons';
import MdIcon from './MdIcon.vue';

type Variant = 'filled' | 'tonal' | 'outlined' | 'text' | 'danger' | 'danger-text';

withDefaults(
    defineProps<{
        variant?: Variant;
        icon?: IconName;
        href?: string;
        type?: 'button' | 'submit';
        disabled?: boolean;
    }>(),
    { variant: 'filled', icon: undefined, href: undefined, type: 'button' },
);

const variants: Record<Variant, string> = {
    filled: 'bg-primary text-on-primary',
    tonal: 'bg-secondary-container text-on-secondary-container',
    outlined: 'border border-outline text-on-surface',
    text: 'text-primary',
    danger: 'bg-error text-on-error',
    'danger-text': 'text-error',
};
</script>

<template>
    <component
        :is="href ? Link : 'button'"
        :href="href"
        :type="href ? undefined : type"
        :disabled="href ? undefined : disabled"
        class="state-layer inline-flex min-h-10 items-center justify-center gap-2 rounded-[1.25rem] py-2 text-label transition-[border-radius] duration-200 ease-standard active:rounded-sm disabled:cursor-not-allowed disabled:border-transparent disabled:bg-on-surface/12 disabled:text-on-surface/40"
        :class="[variants[variant], icon ? 'pr-5 pl-4' : 'px-5']"
    >
        <MdIcon v-if="icon" :name="icon" size="1.25rem" />
        <slot />
    </component>
</template>
