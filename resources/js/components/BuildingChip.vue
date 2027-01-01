<script setup lang="ts">
import { accentOf } from '@/lib/accent';
import type { NamedItem } from '@/types';

defineProps<{ building: NamedItem }>();
</script>

<template>
    <span
        :data-accent="accentOf(building.id)"
        class="inline-flex min-h-6 max-w-40 shrink-0 items-center rounded-sm bg-accent-soft px-2 text-label-sm text-accent-ink"
    >
        <span class="truncate">{{ building.name }}</span>
    </span>
</template>
