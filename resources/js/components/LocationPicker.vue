<script setup lang="ts">
/** Building, room, place: each choice narrows the next. */
import { computed, ref, watch } from 'vue';
import type { Building, Location } from '@/types';
import UiSelect from './UiSelect.vue';

const props = defineProps<{ buildings: Building[]; current?: Location | null; error?: string }>();
const placeId = defineModel<number | ''>({ required: true });

const buildingId = ref<number | ''>(props.current?.building?.id ?? '');
const roomId = ref<number | ''>(props.current?.room?.id ?? '');

const rooms = computed(() => props.buildings.find(({ id }) => id === buildingId.value)?.rooms ?? []);
const places = computed(() => rooms.value.find(({ id }) => id === roomId.value)?.places ?? []);

// A choice with a single answer is made for the user.
const only = (items: { id: number }[]) => (items.length === 1 ? items[0].id : '');

watch(buildingId, () => (roomId.value = only(rooms.value)));
watch(roomId, () => (placeId.value = only(places.value)), { flush: 'sync' });
</script>

<template>
    <div class="grid gap-4">
        <UiSelect v-model="buildingId" label="Building" placeholder="Choose a building" :options="buildings" />
        <UiSelect
            v-model="roomId"
            label="Room"
            :placeholder="buildingId && !rooms.length ? 'This building has no rooms' : 'Choose a room'"
            :options="rooms"
            :disabled="!rooms.length"
        />
        <UiSelect
            v-model="placeId"
            label="Place"
            :placeholder="roomId && !places.length ? 'This room has no places' : 'Choose a place'"
            :options="places"
            :disabled="!places.length"
            :error="error"
        />
    </div>
</template>
