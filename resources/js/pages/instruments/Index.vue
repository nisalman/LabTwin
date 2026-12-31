<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import BuildingChip from '@/components/BuildingChip.vue';
import EmptyState from '@/components/EmptyState.vue';
import InstrumentPhoto from '@/components/InstrumentPhoto.vue';
import MdButton from '@/components/MdButton.vue';
import MdIcon from '@/components/MdIcon.vue';
import PageHeader from '@/components/PageHeader.vue';
import SearchBar from '@/components/SearchBar.vue';
import { locationLine, plural, roomLine } from '@/lib/format';
import { create, index, show } from '@/routes/instruments';
import type { Instrument, Paginated } from '@/types';

defineProps<{ instruments: Paginated<Instrument> | null; term: string }>();

const signedIn = Boolean(usePage().props.auth.user);
</script>

<template>
    <section class="pane min-h-[calc(100dvh-5rem)]">
        <PageHeader :title="signedIn ? 'Instruments' : 'Find an instrument'">
            <MdButton v-if="signedIn" icon="add" :href="create.url()">Add instrument</MdButton>
        </PageHeader>

        <SearchBar live :term="term" class="max-w-3xl" />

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
                <MdButton v-if="signedIn" variant="tonal" :href="index.url()">Show all instruments</MdButton>
            </template>
            <p v-else>Add the first one, then print a label for it.</p>
        </EmptyState>

        <template v-else>
            <p class="mt-6 mb-2 text-body text-on-surface-variant" role="status">
                {{ plural(instruments.meta.total, 'instrument') }}
            </p>
            <ul class="-mx-3">
                <li v-for="instrument in instruments.data" :key="instrument.id">
                    <Link
                        :href="show.url(instrument.id)"
                        class="state-layer grid grid-cols-[auto_1fr_auto] items-center gap-x-4 rounded-md px-3 py-2 md:grid-cols-[auto_5fr_3fr_6fr_auto]"
                    >
                        <InstrumentPhoto :photo="instrument.photo" :building-id="instrument.location?.building?.id" class="size-14 rounded-sm" />
                        <span class="min-w-0">
                            <span class="block truncate text-title">{{ instrument.name }}</span>
                            <span class="block truncate text-body text-on-surface-variant md:hidden">
                                {{ instrument.code }}
                            </span>
                            <span class="block truncate text-body text-on-surface-variant md:hidden">
                                {{ locationLine(instrument.location) }}
                            </span>
                        </span>
                        <span class="truncate text-body tabular-nums max-md:hidden">{{ instrument.code }}</span>
                        <span class="flex min-w-0 items-center gap-3 text-body text-on-surface-variant max-md:hidden">
                            <BuildingChip v-if="instrument.location?.building" :building="instrument.location.building" />
                            <span class="truncate">{{ roomLine(instrument.location) }}</span>
                        </span>
                        <MdIcon name="next" class="text-on-surface-variant" />
                    </Link>
                </li>
            </ul>
            <nav v-if="instruments.meta.last_page > 1" aria-label="Pages" class="mt-6 flex items-center gap-3">
                <MdButton v-if="instruments.links.prev" variant="tonal" icon="prev" :href="instruments.links.prev">
                    Previous
                </MdButton>
                <span class="text-body text-on-surface-variant">
                    Page {{ instruments.meta.current_page }} of {{ instruments.meta.last_page }}
                </span>
                <MdButton v-if="instruments.links.next" variant="tonal" :href="instruments.links.next">Next</MdButton>
            </nav>
        </template>
    </section>
</template>
