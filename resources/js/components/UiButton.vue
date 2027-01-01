<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import type { IconName } from '@/lib/icons';
import UiIcon from './UiIcon.vue';

type Variant = 'filled' | 'outlined' | 'text' | 'danger' | 'danger-text';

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
    filled: 'border-solid bg-solid text-on-solid hover:bg-solid/90',
    outlined: 'border-line bg-card text-ink hover:bg-subtle',
    text: 'border-transparent text-ink hover:bg-subtle',
    danger: 'border-transparent bg-danger text-white hover:bg-danger/90 dark:text-black',
    'danger-text': 'border-line bg-card text-danger hover:bg-danger-soft',
};
</script>

<template>
    <component
        :is="href ? Link : 'button'"
        :href="href"
        :type="href ? undefined : type"
        :disabled="href ? undefined : disabled"
        class="inline-flex min-h-9 items-center justify-center gap-2 rounded-md border px-3 py-1.5 text-label whitespace-nowrap transition-colors duration-150 disabled:cursor-not-allowed disabled:opacity-50 pointer-coarse:min-h-11"
        :class="variants[variant]"
    >
        <UiIcon v-if="icon" :name="icon" size="1rem" />
        <slot />
    </component>
</template>
