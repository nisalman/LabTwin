<script setup lang="ts">
import { Link, useForm } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import ConfirmDelete, { type DeleteTarget } from '@/components/ConfirmDelete.vue';
import EmptyState from '@/components/EmptyState.vue';
import UiBadge from '@/components/UiBadge.vue';
import UiButton from '@/components/UiButton.vue';
import UiDialog from '@/components/UiDialog.vue';
import UiIcon from '@/components/UiIcon.vue';
import UiIconButton from '@/components/UiIconButton.vue';
import UiSelect from '@/components/UiSelect.vue';
import UiTextField from '@/components/UiTextField.vue';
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
        <PageHeader title="Locations">
            <UiButton icon="add" @click="openDialog('building', null)">Add building</UiButton>
        </PageHeader>
        <section v-if="!buildings.length" class="card">
            <EmptyState icon="building" title="No buildings yet">
                Add a building, then its rooms, then the shelves, cabinets or benches where instruments are kept.
            </EmptyState>
        </section>

        <div class="grid gap-3">
            <section
                v-for="building in buildings"
                :key="building.id"
                class="card"
                :data-accent="accentOf(building.id)"
                :aria-labelledby="`building-${building.id}`"
            >
                <header class="flex flex-wrap items-center gap-2">
                    <span class="grid size-9 shrink-0 place-items-center rounded-md bg-accent text-white">
                        <UiIcon name="building" size="1.125rem" />
                    </span>
                    <h2 :id="`building-${building.id}`" class="mr-auto ml-1 text-title-lg wrap-anywhere">{{ building.name }}</h2>
                    <div class="flex gap-2">
                        <UiButton variant="outlined" icon="add" @click="openDialog('room', null, building.id)">Add room</UiButton>
                        <UiIconButton outlined icon="edit" :label="`Edit ${building.name}`" @click="openDialog('building', building)" />
                        <UiIconButton outlined icon="delete" :label="`Delete ${building.name}`" @click="askDelete('building', building)" />
                    </div>
                </header>

                <p v-if="!building.rooms.length" class="mt-4 text-body-lg text-muted">No rooms yet.</p>

                <div v-else class="mt-4 grid items-start gap-3 md:grid-cols-2 xl:grid-cols-3">
                    <article v-for="room in building.rooms" :key="room.id" class="rounded-md border border-line">
                        <header class="flex items-center gap-1 rounded-t-md bg-accent-soft p-3">
                            <div class="mr-auto min-w-0">
                                <h3 class="text-title wrap-anywhere">{{ room.name }}</h3>
                                <Link
                                    :href="instruments.url({ query: { q: room.name } })"
                                    class="text-body text-ink underline underline-offset-2"
                                >
                                    {{ plural(room.instruments_count ?? 0, 'instrument') }}
                                </Link>
                            </div>
                            <UiIconButton icon="edit" :label="`Edit ${room.name}`" @click="openDialog('room', room, building.id)" />
                            <UiIconButton icon="delete" :label="`Delete ${room.name}`" @click="askDelete('room', room)" />
                        </header>
                        <ul class="divide-y divide-line px-3">
                            <li v-for="place in room.places" :key="place.id" class="flex min-h-11 items-center gap-1">
                                <span class="mr-auto min-w-0 text-body-lg wrap-anywhere">{{ place.name }}</span>
                                <UiBadge class="tabular-nums">
                                    <span class="sr-only">Instruments: </span>{{ place.instruments_count }}
                                </UiBadge>
                                <UiIconButton icon="edit" :label="`Edit ${place.name}`" @click="openDialog('place', place, room.id)" />
                                <UiIconButton icon="delete" :label="`Delete ${place.name}`" @click="askDelete('place', place)" />
                            </li>
                        </ul>
                        <div class="p-1.5" :class="room.places.length > 0 && 'border-t border-line'">
                            <UiButton variant="text" icon="add" @click="openDialog('place', null, room.id)">Add place</UiButton>
                        </div>
                    </article>
                </div>
            </section>
        </div>

        <UiDialog v-model:open="dialogOpen" :title="`${editing.id === null ? 'Add' : 'Edit'} ${editing.kind}`">
            <form class="grid gap-4" novalidate @submit.prevent="submit">
                <UiTextField v-model="form.name" label="Name" autofocus :error="form.errors.name" />
                <UiSelect
                    v-if="parentKey[editing.kind] === 'building_id'"
                    v-model="form.building_id"
                    label="Building"
                    :options="buildings"
                    :error="form.errors.building_id"
                />
                <UiSelect
                    v-if="parentKey[editing.kind] === 'room_id'"
                    v-model="form.room_id"
                    label="Room"
                    :options="rooms"
                    :error="form.errors.room_id"
                />
                <div class="mt-2 flex justify-end gap-2">
                    <UiButton variant="outlined" @click="dialogOpen = false">Cancel</UiButton>
                    <UiButton type="submit" :disabled="form.processing">
                        {{ editing.id === null ? `Add ${editing.kind}` : 'Save changes' }}
                    </UiButton>
                </div>
            </form>
        </UiDialog>

        <ConfirmDelete v-model="deleting" />
    </div>
</template>
