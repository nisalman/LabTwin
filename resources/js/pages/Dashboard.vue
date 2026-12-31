<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import EmptyState from '@/components/EmptyState.vue';
import InstrumentPhoto from '@/components/InstrumentPhoto.vue';
import MdButton from '@/components/MdButton.vue';
import PageHeader from '@/components/PageHeader.vue';
import { accentOf } from '@/lib/accent';
import { formatDate, locationLine, plural } from '@/lib/format';
import { locations } from '@/routes';
import { create, index, show } from '@/routes/instruments';
import type { Building, Instrument } from '@/types';

const props = defineProps<{ buildings: Building[]; recent: Instrument[]; calibrations: Instrument[] }>();

const sum = (building: Building) => building.rooms.reduce((total, room) => total + (room.instruments_count ?? 0), 0);
const total = computed(() => props.buildings.reduce((count, building) => count + sum(building), 0));
</script>

<template>
    <div class="grid items-start gap-3 lg:grid-cols-[3fr_2fr]">
        <section class="pane">
            <PageHeader title="Overview">
                <MdButton icon="add" :href="create.url()">Add instrument</MdButton>
            </PageHeader>

            <template v-if="buildings.length">
                <p class="-mt-3 mb-5 text-body-lg text-on-surface-variant">
                    {{ plural(total, 'instrument') }} in {{ plural(buildings.length, 'building') }}
                </p>
                <!-- One sign per building, in the colour it has on every page -->
                <div class="grid items-start gap-3 sm:grid-cols-2">
                    <section
                        v-for="building in buildings"
                        :key="building.id"
                        :data-accent="accentOf(building.id)"
                        class="sign rounded-lg"
                    >
                        <div class="p-3">
                            <h2 class="flex justify-between gap-4 border-b border-white/40 px-3 pt-2 pb-3 text-title-lg">
                                {{ building.name }}<span class="tabular-nums">{{ sum(building) }}</span>
                            </h2>
                            <Link
                                v-for="room in building.rooms"
                                :key="room.id"
                                :href="index.url({ query: { q: room.name } })"
                                class="state-layer mt-1 flex min-h-11 items-center justify-between gap-4 rounded-sm px-3 text-body-lg focus-visible:outline-white"
                            >
                                {{ room.name }}<span class="tabular-nums">{{ room.instruments_count }}</span>
                            </Link>
                            <p v-if="!building.rooms.length" class="px-3 py-2 text-body">No rooms yet</p>
                        </div>
                    </section>
                </div>
            </template>
            <EmptyState v-else icon="building" title="Start with a building">
                Instruments belong to a place in a room. Add your buildings, rooms and places first.
                <MdButton :href="locations.url()">Go to locations</MdButton>
            </EmptyState>
        </section>

        <div class="grid gap-3">
            <section class="pane">
                <h2 class="mb-2 text-title-lg">Recently changed</h2>
                <ul class="-mx-3">
                    <li v-for="instrument in recent" :key="instrument.id">
                        <Link
                            :href="show.url(instrument.id)"
                            class="state-layer flex min-h-16 items-center gap-4 rounded-md px-3 py-2"
                        >
                            <InstrumentPhoto :photo="instrument.photo" :building-id="instrument.location?.building?.id" class="size-12 rounded-sm" />
                            <span class="min-w-0">
                                <span class="block truncate text-title">{{ instrument.name }}</span>
                                <span class="block truncate text-body text-on-surface-variant">
                                    {{ locationLine(instrument.location) }}
                                </span>
                            </span>
                        </Link>
                    </li>
                </ul>
                <p v-if="!recent.length" class="text-body text-on-surface-variant">Nothing here yet.</p>
            </section>

            <section class="pane">
                <h2 class="mb-2 text-title-lg">Oldest calibration dates</h2>
                <ul class="-mx-3">
                    <li v-for="instrument in calibrations" :key="instrument.id">
                        <Link
                            :href="show.url(instrument.id)"
                            class="state-layer flex min-h-12 items-center justify-between gap-4 rounded-md px-3"
                        >
                            <span class="truncate text-body-lg">{{ instrument.name }}</span>
                            <time class="shrink-0 text-body text-on-surface-variant" :datetime="instrument.calibration_date!">
                                {{ formatDate(instrument.calibration_date) }}
                            </time>
                        </Link>
                    </li>
                </ul>
                <p v-if="!calibrations.length" class="text-body text-on-surface-variant">No dates recorded yet.</p>
            </section>
        </div>
    </div>
</template>
