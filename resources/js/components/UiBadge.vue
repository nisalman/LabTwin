<script setup lang="ts">
export type Tone = 'success' | 'danger' | 'warning' | 'info' | 'neutral';

withDefaults(defineProps<{ tone?: Tone }>(), { tone: 'neutral' });

const tones: Record<Tone, string> = {
    success: 'bg-success-soft text-success-ink',
    danger: 'bg-danger-soft text-danger',
    warning: 'bg-warning-soft text-warning-ink',
    info: 'bg-info-soft text-info-ink',
    neutral: 'bg-subtle text-muted',
};
</script>

<template>
    <span class="inline-flex min-h-6 shrink-0 items-center rounded-sm px-2 text-label-sm whitespace-nowrap" :class="tones[tone]">
        <slot />
    </span>
</template>
