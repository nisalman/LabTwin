<script setup lang="ts">
import { accentOf } from '@/lib/accent';

defineProps<{ photo: string | null; initials: string; userId: number }>();
</script>

<template>
    <img v-if="photo" :src="photo" alt="" class="size-9 shrink-0 rounded-full border border-line object-cover" />
    <span
        v-else
        aria-hidden="true"
        :data-accent="accentOf(userId)"
        class="grid size-9 shrink-0 place-items-center rounded-full bg-accent-soft text-label text-accent-ink"
    >
        {{ initials }}
    </span>
</template>
