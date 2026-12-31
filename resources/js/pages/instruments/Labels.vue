<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import MdButton from '@/components/MdButton.vue';
import { plural } from '@/lib/format';
import { show } from '@/routes/instruments';
import type { Instrument } from '@/types';

defineProps<{ instrument: Instrument; barcode: string | null; count: number }>();

const print = () => window.print();
</script>

<template>
    <Head :title="`Labels for ${instrument.name}`" />

    <header class="pane mb-4 flex flex-wrap items-center gap-3 print:hidden">
        <h1 class="min-w-0 flex-1 basis-60 text-headline-sm wrap-anywhere">
            {{ plural(count, 'label') }} for {{ instrument.name }}
        </h1>
        <MdButton variant="text" :href="show.url(instrument.id)">Back</MdButton>
        <MdButton icon="print" @click="print">Print</MdButton>
    </header>

    <ul class="grid grid-cols-[repeat(auto-fill,minmax(60mm,1fr))] gap-[3mm]">
        <li
            v-for="number in count"
            :key="number"
            class="break-inside-avoid rounded-xs border border-dashed border-outline bg-white p-[3mm] text-center text-black print:border-black/40"
        >
            <p class="truncate text-label">{{ instrument.name }}</p>
            <div v-if="barcode" class="my-1 [&>svg]:h-[12mm] [&>svg]:w-full" v-html="barcode" />
            <p class="text-body tabular-nums wrap-anywhere">{{ instrument.code }}</p>
        </li>
    </ul>
</template>
