<script setup lang="ts">
import { accentOf } from '@/lib/accent';
import type { NamedItem } from '@/types';

defineProps<{ building: NamedItem }>();
</script>

<template>
    <span
        :data-accent="accentOf(building.id)"
        class="inline-flex h-7 max-w-40 shrink-0 items-center rounded-sm bg-accent-container px-3 text-label-sm text-on-accent-container"
    >
        <span class="truncate">{{ building.name }}</span>
    </span>
</template>
