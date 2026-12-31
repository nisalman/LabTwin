<script setup lang="ts">
import { Link, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import ConfirmDelete, { type DeleteTarget } from '@/components/ConfirmDelete.vue';
import EmptyState from '@/components/EmptyState.vue';
import MdButton from '@/components/MdButton.vue';
import MdDialog from '@/components/MdDialog.vue';
import MdIconButton from '@/components/MdIconButton.vue';
import MdSelect from '@/components/MdSelect.vue';
import MdTextField from '@/components/MdTextField.vue';
import PageHeader from '@/components/PageHeader.vue';
import { accentOf } from '@/lib/accent';
import { plural } from '@/lib/format';
import * as buildingRoutes from '@/routes/buildings';
import { index as instruments } from '@/routes/instruments';
import * as placeRoutes from '@/routes/places';
import * as roomRoutes from '@/routes/rooms';
import type { Building, NamedItem } from '@/types';

const props = defineProps<{ buildings: Building[] }>();

type Kind = 'building' | 'room' | 'place';

const routes = { building: buildingRoutes, room: roomRoutes, place: placeRoutes };
const parentKey = { building: null, room: 'building_id', place: 'room_id' } as const;

/* One dialog adds and renames buildings, rooms and places. */

const dialogOpen = ref(false);
const editing = ref<{ kind: Kind; id: number | null }>({ kind: 'building', id: null });
const form = useForm<{ name: string; building_id: number | ''; room_id: number | '' }>({
    name: '',
    building_id: '',
    room_id: '',
});

const rooms = computed<NamedItem[]>(() =>
    props.buildings.flatMap((building) =>
        building.rooms.map((room) => ({ id: room.id, name: `${building.name}, ${room.name}` })),
    ),
);

function openDialog(kind: Kind, item: NamedItem | null, parentId?: number) {
    editing.value = { kind, id: item?.id ?? null };
    form.clearErrors();
    form.name = item?.name ?? '';
    form.building_id = kind === 'room' ? (parentId ?? '') : '';
    form.room_id = kind === 'place' ? (parentId ?? '') : '';
    dialogOpen.value = true;
}

function submit() {
    const { kind, id } = editing.value;

    form.submit(id === null ? routes[kind].store() : routes[kind].update(id), {
        preserveScroll: true,
        onSuccess: () => (dialogOpen.value = false),
    });
}

const deleting = ref<DeleteTarget | null>(null);
const askDelete = (kind: Kind, item: NamedItem) =>
    (deleting.value = { name: item.name, url: routes[kind].destroy.url(item.id) });
</script>

<template>
    <div>
        <PageHeader title="Locations" class="mb-3! px-5 md:px-6 md:py-1">
            <MdButton icon="add" @click="openDialog('building', null)">Add building</MdButton>
        </PageHeader>
        <section v-if="!buildings.length" class="pane">
            <EmptyState icon="building" title="No buildings yet">
                Add a building, then its rooms, then the shelves, cabinets or benches where instruments are kept.
            </EmptyState>
        </section>

        <div class="grid gap-3">
            <section
                v-for="building in buildings"
                :key="building.id"
                class="pane pane-accent"
                :data-accent="accentOf(building.id)"
                :aria-labelledby="`building-${building.id}`"
            >
                <header class="flex flex-wrap items-center gap-1">
                    <h2 :id="`building-${building.id}`" class="mr-auto text-headline-sm wrap-anywhere">{{ building.name }}</h2>
                    <MdButton variant="text" icon="add" @click="openDialog('room', null, building.id)">Add room</MdButton>
                    <MdIconButton icon="edit" :label="`Edit ${building.name}`" @click="openDialog('building', building)" />
                    <MdIconButton icon="delete" :label="`Delete ${building.name}`" @click="askDelete('building', building)" />
                </header>

                <p v-if="!building.rooms.length" class="mt-2 text-body text-on-surface-variant">No rooms yet.</p>

                <div class="mt-4 grid items-start gap-3 lg:grid-cols-2">
                    <article v-for="room in building.rooms" :key="room.id" class="rounded-lg bg-accent-container/60 p-4">
                        <header class="flex items-center gap-1">
                            <div class="mr-auto min-w-0">
                                <h3 class="text-title wrap-anywhere">{{ room.name }}</h3>
                                <Link
                                    :href="instruments.url({ query: { q: room.name } })"
                                    class="text-body text-on-surface-variant underline underline-offset-2"
                                >
                                    {{ plural(room.instruments_count ?? 0, 'instrument') }}
                                </Link>
                            </div>
                            <MdIconButton icon="edit" :label="`Edit ${room.name}`" @click="openDialog('room', room, building.id)" />
                            <MdIconButton icon="delete" :label="`Delete ${room.name}`" @click="askDelete('room', room)" />
                        </header>
                        <ul class="mt-3 border-t border-outline-variant pt-1">
                            <li v-for="place in room.places" :key="place.id" class="flex min-h-11 items-center gap-1">
                                <span class="mr-auto min-w-0 text-body-lg wrap-anywhere">{{ place.name }}</span>
                                <span class="px-2 text-body text-on-surface-variant tabular-nums">
                                    <span class="sr-only">Instruments: </span>{{ place.instruments_count }}
                                </span>
                                <MdIconButton icon="edit" :label="`Edit ${place.name}`" @click="openDialog('place', place, room.id)" />
                                <MdIconButton icon="delete" :label="`Delete ${place.name}`" @click="askDelete('place', place)" />
                            </li>
                        </ul>
                        <MdButton variant="text" icon="add" class="-ml-2" @click="openDialog('place', null, room.id)">
                            Add place
                        </MdButton>
                    </article>
                </div>
            </section>
        </div>

        <MdDialog v-model:open="dialogOpen" :title="`${editing.id === null ? 'Add' : 'Edit'} ${editing.kind}`">
            <form class="grid gap-4" novalidate @submit.prevent="submit">
                <MdTextField v-model="form.name" label="Name" autofocus :error="form.errors.name" />
                <MdSelect
                    v-if="parentKey[editing.kind] === 'building_id'"
                    v-model="form.building_id"
                    label="Building"
                    :options="buildings"
                    :error="form.errors.building_id"
                />
                <MdSelect
                    v-if="parentKey[editing.kind] === 'room_id'"
                    v-model="form.room_id"
                    label="Room"
                    :options="rooms"
                    :error="form.errors.room_id"
                />
                <div class="mt-2 flex justify-end gap-2">
                    <MdButton variant="text" @click="dialogOpen = false">Cancel</MdButton>
                    <MdButton type="submit" :disabled="form.processing">
                        {{ editing.id === null ? `Add ${editing.kind}` : 'Save changes' }}
                    </MdButton>
                </div>
            </form>
        </MdDialog>

        <ConfirmDelete v-model="deleting" />
    </div>
</template>
