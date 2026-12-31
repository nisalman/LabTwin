<script setup lang="ts">
defineProps<{ photo: string | null; initials: string }>();
</script>

<template>
    <img v-if="photo" :src="photo" alt="" class="size-10 shrink-0 rounded-[1.25rem] object-cover" />
    <span
        v-else
        aria-hidden="true"
        class="grid size-10 shrink-0 place-items-center rounded-[1.25rem] bg-tertiary-container text-label text-on-tertiary-container"
    >
        {{ initials }}
    </span>
</template>
