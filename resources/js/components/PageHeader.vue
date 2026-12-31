<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import MdIconButton from './MdIconButton.vue';

defineOptions({ inheritAttrs: false });
defineProps<{ title: string; back?: { label: string; href: string } }>();
</script>

<template>
    <Head :title="title" />
    <header v-bind="$attrs" class="mb-6 flex flex-wrap items-center gap-x-3 gap-y-3">
        <MdIconButton v-if="back" icon="arrowBack" :label="`Back to ${back.label}`" :href="back.href" class="-ml-2" />
        <h1 class="min-w-0 flex-1 basis-32 text-headline-sm wrap-anywhere sm:basis-60 sm:text-headline">{{ title }}</h1>
        <div v-if="$slots.default" class="flex flex-wrap gap-2"><slot /></div>
    </header>
</template>
