<script setup lang="ts">
import { accentOf } from '@/lib/accent';

defineProps<{ photo: string | null; initials: string; userId: number }>();
</script>

<template>
    <img v-if="photo" :src="photo" alt="" class="size-10 shrink-0 rounded-[1.25rem] object-cover" />
    <span
        v-else
        aria-hidden="true"
        :data-accent="accentOf(userId)"
        class="grid size-10 shrink-0 place-items-center rounded-[1.25rem] bg-accent-container text-label text-on-accent-container"
    >
        {{ initials }}
    </span>
</template>
