<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import UiIconButton from './UiIconButton.vue';

defineProps<{ title: string; back?: { label: string; href: string } }>();
</script>

<template>
    <div class="flex min-h-19 flex-wrap items-center gap-3 py-5">
        <Head :title="title" />
        <UiIconButton v-if="back" outlined icon="arrowBack" :label="`Back to ${back.label}`" :href="back.href" />
        <h1 class="min-w-0 flex-1 basis-40 text-headline wrap-anywhere">{{ title }}</h1>
        <div v-if="$slots.default" class="flex flex-wrap gap-2"><slot /></div>
    </div>
</template>
