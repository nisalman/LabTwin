<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import UiButton from '@/components/UiButton.vue';
import { plural } from '@/lib/format';
import { show } from '@/routes/instruments';
import type { Instrument } from '@/types';

defineProps<{ instrument: Instrument; barcode: string | null; count: number }>();

const print = () => window.print();
</script>

<template>
    <Head :title="`Labels for ${instrument.name}`" />

    <header class="card mb-4 flex flex-wrap items-center gap-3 print:hidden">
        <h1 class="min-w-0 flex-1 basis-60 text-title-lg wrap-anywhere">
            {{ plural(count, 'label') }} for {{ instrument.name }}
        </h1>
        <UiButton variant="outlined" :href="show.url(instrument.id)">Back</UiButton>
        <UiButton icon="print" @click="print">Print</UiButton>
    </header>

    <ul class="grid grid-cols-[repeat(auto-fill,minmax(60mm,1fr))] gap-[3mm]">
        <li
            v-for="number in count"
            :key="number"
            class="break-inside-avoid rounded-sm border border-dashed border-line bg-white p-[3mm] text-center text-black print:border-black/40"
        >
            <p class="truncate text-label">{{ instrument.name }}</p>
            <div v-if="barcode" class="my-1 [&>svg]:h-[12mm] [&>svg]:w-full" v-html="barcode" />
            <p class="text-body tabular-nums wrap-anywhere">{{ instrument.code }}</p>
        </li>
    </ul>
</template>
