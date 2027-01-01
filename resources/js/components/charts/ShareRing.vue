<script setup lang="ts">
/** A share of the whole, as a ring around its percentage. */
defineProps<{ percent: number; label: string }>();
</script>

<template>
    <span class="relative grid size-10 shrink-0 place-items-center" role="img" :aria-label="`${percent}% ${label}`" :title="`${percent}% ${label}`">
        <svg viewBox="0 0 36 36" class="absolute inset-0 -rotate-90 text-accent">
            <circle cx="18" cy="18" r="16" fill="none" stroke="var(--subtle)" stroke-width="3" />
            <circle
                v-if="percent"
                cx="18"
                cy="18"
                r="16"
                fill="none"
                stroke="currentColor"
                stroke-width="3"
                pathLength="100"
                :stroke-dasharray="`${percent} 100`"
            />
        </svg>
        <span class="text-[0.6875rem] font-semibold tabular-nums">{{ percent }}%</span>
    </span>
</template>
