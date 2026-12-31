<script setup lang="ts">
defineProps<{ onSign?: boolean }>();
</script>

<template>
    <span class="flex items-center gap-3">
        <svg viewBox="0 0 32 32" class="size-8 shrink-0" aria-hidden="true">
            <rect width="32" height="32" rx="8" :class="onSign ? 'fill-white' : 'fill-brand'" />
            <path d="M0 8a8 8 0 0 1 5-7.4v30.8A8 8 0 0 1 0 24Z" fill="#f07a00" />
            <path d="M12 7v18h12" fill="none" stroke-width="4" :class="onSign ? 'stroke-brand' : 'stroke-white'" />
        </svg>
        <span class="text-title-lg">LabTwin</span>
    </span>
</template>
