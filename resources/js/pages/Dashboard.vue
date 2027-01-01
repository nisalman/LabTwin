<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import BuildingChip from '@/components/BuildingChip.vue';
import ColumnChart from '@/components/charts/ColumnChart.vue';
import ShareRing from '@/components/charts/ShareRing.vue';
import TrendArea from '@/components/charts/TrendArea.vue';
import EmptyState from '@/components/EmptyState.vue';
import InstrumentPhoto from '@/components/InstrumentPhoto.vue';
import PageHeader from '@/components/PageHeader.vue';
import UiBadge from '@/components/UiBadge.vue';
import UiButton from '@/components/UiButton.vue';
import UiIcon from '@/components/UiIcon.vue';
import { accentOf } from '@/lib/accent';
import { calibrationAge, formatDate, plural, roomLine } from '@/lib/format';
import { locations } from '@/routes';
import { create, index, show } from '@/routes/instruments';
import type { Building, Instrument, Point } from '@/types';

const props = defineProps<{
    stats: { total: number; added: number; old: number };
    growth: Point[];
    calibrated: Point[];
    buildings: Building[];
    recent: Instrument[];
    calibrations: Instrument[];
}>();

const sum = (building: Building) => building.rooms.reduce((total, room) => total + (room.instruments_count ?? 0), 0);
const share = (count: number) => Math.round((count / Math.max(1, props.stats.total)) * 100);

const bars = computed(() => props.buildings.map((building) => ({ building, count: sum(building) })).sort((a, b) => b.count - a.count));
const longest = computed(() => Math.max(1, ...bars.value.map(({ count }) => count)));

const rooms = computed(() =>
    props.buildings
        .flatMap((building) => building.rooms.map((room) => ({ ...room, building, count: room.instruments_count ?? 0 })))
        .filter(({ count }) => count > 0)
        .sort((a, b) => b.count - a.count)
        .slice(0, 5),
);
</script>

<template>
    <PageHeader title="Overview">
        <UiButton icon="add" :href="create.url()">Add instrument</UiButton>
    </PageHeader>

    <section v-if="!buildings.length" class="card">
        <EmptyState icon="building" title="Start with a building">
            Instruments belong to a place in a room. Add your buildings, rooms and places first.
            <UiButton :href="locations.url()">Go to locations</UiButton>
        </EmptyState>
    </section>

    <div v-else class="grid gap-3">
        <div class="grid gap-3 lg:grid-cols-2 xl:grid-cols-[3fr_4fr_5fr]">
            <div class="grid gap-3 max-xl:lg:col-span-2 max-xl:sm:grid-cols-2">
                <section class="card" data-accent="green">
                    <div class="mb-3 flex items-start justify-between gap-3">
                        <div>
                            <h2 class="text-body text-muted">Instruments</h2>
                            <p class="flex flex-wrap items-center gap-x-2">
                                <span class="text-display">{{ stats.total }}</span>
                                <UiBadge v-if="stats.added" tone="success">+{{ stats.added }} this month</UiBadge>
                            </p>
                        </div>
                        <span class="grid size-9 place-items-center rounded-md bg-accent text-white"><UiIcon name="instrument" size="1.125rem" /></span>
                    </div>
                    <TrendArea :points="growth" title="Instruments at the end of each month" />
                </section>

                <section class="card flex flex-col" data-accent="orange">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h2 class="text-body text-muted">Calibrated over a year ago</h2>
                            <p class="text-display">{{ stats.old }}</p>
                        </div>
                        <span class="grid size-9 place-items-center rounded-md bg-accent text-white"><UiIcon name="calendar" size="1.125rem" /></span>
                    </div>
                    <div class="mt-auto pt-4">
                        <div class="h-2 overflow-hidden rounded-full bg-subtle">
                            <div class="h-full rounded-full bg-accent" :style="{ width: `${share(stats.old)}%` }" />
                        </div>
                        <p class="mt-2 text-body text-muted">{{ share(stats.old) }}% of all instruments</p>
                    </div>
                </section>
            </div>

            <section class="card">
                <h2 class="mb-4 text-title-lg">Instruments by building</h2>
                <ul class="grid gap-1">
                    <li v-for="{ building, count } in bars" :key="building.id" :data-accent="accentOf(building.id)">
                        <Link
                            :href="index.url({ query: { q: building.name } })"
                            class="-mx-2 grid grid-cols-[6.5rem_1fr] items-center gap-3 rounded-md px-2 py-2 transition-colors duration-150 hover:bg-subtle"
                        >
                            <span class="truncate text-body text-muted" :title="building.name">{{ building.name }}</span>
                            <span class="flex items-center gap-2">
                                <span v-if="count" class="h-4 rounded-r-sm bg-accent" :style="{ width: `${(count / longest) * 85}%` }" />
                                <span class="text-label tabular-nums">{{ count }}</span>
                            </span>
                        </Link>
                    </li>
                </ul>
            </section>

            <section class="card flex flex-col" data-accent="green">
                <h2 class="text-title-lg">Calibrations by month</h2>
                <p class="mb-5 text-body text-muted">Instruments by their recorded calibration date</p>
                <ColumnChart :points="calibrated" title="Instruments by month of calibration" />
            </section>
        </div>

        <div class="grid gap-3 xl:grid-cols-2">
            <section class="card">
                <div class="mb-2 flex items-center justify-between gap-3">
                    <h2 class="text-title-lg">Recently changed</h2>
                    <UiButton variant="outlined" :href="index.url()">View all</UiButton>
                </div>
                <ul>
                    <li v-for="instrument in recent" :key="instrument.id">
                        <Link
                            :href="show.url(instrument.id)"
                            class="-mx-2 flex min-h-13 items-center gap-3 rounded-md px-2 py-1.5 transition-colors duration-150 hover:bg-subtle"
                        >
                            <InstrumentPhoto :photo="instrument.photo" :building-id="instrument.location?.building?.id" class="size-9" />
                            <span class="min-w-0 flex-1">
                                <span class="block truncate text-body-sm text-muted">{{ instrument.code }}</span>
                                <span class="block truncate text-title">{{ instrument.name }}</span>
                            </span>
                            <span class="min-w-0 flex-1 max-sm:hidden">
                                <span class="block text-body-sm text-muted">Location</span>
                                <span class="block truncate text-title">{{ roomLine(instrument.location) }}</span>
                            </span>
                            <BuildingChip v-if="instrument.location?.building" :building="instrument.location.building" />
                        </Link>
                    </li>
                </ul>
                <p v-if="!recent.length" class="text-body-lg text-muted">Nothing here yet.</p>
            </section>

            <section class="card">
                <div class="mb-2 flex items-center justify-between gap-3">
                    <h2 class="text-title-lg">Rooms with most instruments</h2>
                    <UiButton variant="outlined" :href="locations.url()">View all</UiButton>
                </div>
                <ul>
                    <li v-for="room in rooms" :key="room.id" :data-accent="accentOf(room.building.id)">
                        <Link
                            :href="index.url({ query: { q: room.name } })"
                            class="-mx-2 flex min-h-13 items-center gap-3 rounded-md px-2 py-1.5 transition-colors duration-150 hover:bg-subtle"
                        >
                            <span class="min-w-0 flex-[2]">
                                <span class="block truncate text-body-sm text-muted">{{ room.building.name }}</span>
                                <span class="block truncate text-title">{{ room.name }}</span>
                            </span>
                            <span class="flex-1">
                                <span class="block text-body-sm text-muted">Instruments</span>
                                <span class="block text-title tabular-nums">{{ room.count }}</span>
                            </span>
                            <ShareRing :percent="share(room.count)" label="of all instruments" />
                        </Link>
                    </li>
                </ul>
                <p v-if="!rooms.length" class="text-body-lg text-muted">Nothing here yet.</p>
            </section>
        </div>

        <section class="card">
            <h2 class="mb-3 text-title-lg">Oldest calibration dates</h2>
            <table v-if="calibrations.length" class="data-table">
                <thead>
                    <tr>
                        <th class="max-md:hidden">Code</th>
                        <th>Instrument</th>
                        <th class="max-lg:hidden">Inventory number</th>
                        <th class="max-md:hidden">Building</th>
                        <th class="max-lg:hidden">Room and place</th>
                        <th>Calibrated</th>
                        <th class="max-sm:hidden">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="instrument in calibrations" :key="instrument.id">
                        <td class="text-muted max-md:hidden">{{ instrument.code }}</td>
                        <td>
                            <Link :href="show.url(instrument.id)" class="row-link">{{ instrument.name }}</Link>
                        </td>
                        <td class="text-muted max-lg:hidden">{{ instrument.inventory_number }}</td>
                        <td class="max-md:hidden">
                            <BuildingChip v-if="instrument.location?.building" :building="instrument.location.building" />
                        </td>
                        <td class="text-muted max-lg:hidden">{{ roomLine(instrument.location) }}</td>
                        <td class="whitespace-nowrap">{{ formatDate(instrument.calibration_date) }}</td>
                        <td class="max-sm:hidden">
                            <UiBadge :tone="calibrationAge(instrument.calibration_date).tone">
                                {{ calibrationAge(instrument.calibration_date).label }}
                            </UiBadge>
                        </td>
                    </tr>
                </tbody>
            </table>
            <p v-else class="text-body-lg text-muted">No dates recorded yet.</p>
        </section>
    </div>
</template>
