<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import BuildingChip from '@/components/BuildingChip.vue';
import EmptyState from '@/components/EmptyState.vue';
import InstrumentPhoto from '@/components/InstrumentPhoto.vue';
import UiButton from '@/components/UiButton.vue';
import PageHeader from '@/components/PageHeader.vue';
import SearchBar from '@/components/SearchBar.vue';
import { formatDate, locationLine, plural, roomLine } from '@/lib/format';
import { create, index, show } from '@/routes/instruments';
import type { Instrument, Paginated } from '@/types';

defineProps<{ instruments: Paginated<Instrument> | null; term: string }>();

const signedIn = Boolean(usePage().props.auth.user);
</script>

<template>
    <PageHeader :title="signedIn ? 'Instruments' : 'Find an instrument'">
        <UiButton v-if="signedIn" icon="add" :href="create.url()">Add instrument</UiButton>
    </PageHeader>

    <section class="card">
        <div class="flex flex-wrap items-center justify-between gap-x-6 gap-y-3">
            <SearchBar live :term="term" class="w-full max-w-xl" />
            <p v-if="instruments?.data.length" class="text-body-lg text-muted" role="status">
                {{ plural(instruments.meta.total, 'instrument') }}
            </p>
        </div>

        <EmptyState v-if="!instruments" icon="barcode" title="Scan the label, or type what you know">
            <p>A name, code, inventory number, room or building is enough. Scanning opens the instrument directly.</p>
        </EmptyState>

        <EmptyState
            v-else-if="!instruments.data.length"
            icon="search"
            :title="term ? `No instrument matches “${term}”` : 'No instruments yet'"
        >
            <template v-if="term">
                <p>Check the spelling, or try part of the name, the code or the room.</p>
                <UiButton v-if="signedIn" variant="outlined" :href="index.url()">Show all instruments</UiButton>
            </template>
            <p v-else>Add the first one, then print a label for it.</p>
        </EmptyState>

        <template v-else>
            <table class="data-table mt-2">
                <thead class="max-md:sr-only">
                    <tr>
                        <th class="max-md:hidden">Code</th>
                        <th>Instrument</th>
                        <th class="max-xl:hidden">Inventory number</th>
                        <th class="max-md:hidden">Building</th>
                        <th class="max-md:hidden">Room and place</th>
                        <th class="max-lg:hidden">Calibrated</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="instrument in instruments.data" :key="instrument.id">
                        <td class="whitespace-nowrap text-muted max-md:hidden">{{ instrument.code }}</td>
                        <td>
                            <div class="flex items-center gap-3">
                                <InstrumentPhoto
                                    :photo="instrument.photo"
                                    :building-id="instrument.location?.building?.id"
                                    class="size-9 max-md:size-12"
                                />
                                <div class="min-w-0">
                                    <Link :href="show.url(instrument.id)" class="row-link">{{ instrument.name }}</Link>
                                    <p class="text-body text-muted md:hidden">{{ instrument.code }}</p>
                                    <p class="text-body text-muted md:hidden">{{ locationLine(instrument.location) }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="text-muted max-xl:hidden">{{ instrument.inventory_number }}</td>
                        <td class="max-md:hidden">
                            <BuildingChip v-if="instrument.location?.building" :building="instrument.location.building" />
                        </td>
                        <td class="text-muted max-md:hidden">{{ roomLine(instrument.location) }}</td>
                        <td class="whitespace-nowrap text-muted max-lg:hidden">{{ formatDate(instrument.calibration_date) }}</td>
                    </tr>
                </tbody>
            </table>
            <nav
                v-if="instruments.meta.last_page > 1"
                aria-label="Pages"
                class="mt-3 flex flex-wrap items-center justify-between gap-3 border-t border-line pt-4"
            >
                <span class="text-body-lg text-muted">
                    Showing {{ instruments.meta.from }} to {{ instruments.meta.to }}, page {{ instruments.meta.current_page }} of
                    {{ instruments.meta.last_page }}
                </span>
                <span class="flex gap-2">
                    <UiButton v-if="instruments.links.prev" variant="outlined" icon="prev" :href="instruments.links.prev">
                        Previous
                    </UiButton>
                    <UiButton v-if="instruments.links.next" variant="outlined" :href="instruments.links.next">Next</UiButton>
                </span>
            </nav>
        </template>
    </section>
</template>
