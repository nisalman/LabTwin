<script setup lang="ts">
import { onBeforeUnmount, ref, useId } from 'vue';
import MdIcon from './MdIcon.vue';

defineProps<{ current: string | null; error?: string; round?: boolean }>();

const file = defineModel<File | null>({ required: true });
const preview = ref<string | null>(null);
const id = useId();

function pick(event: Event) {
    file.value = (event.target as HTMLInputElement).files?.[0] ?? null;
    if (preview.value) URL.revokeObjectURL(preview.value);
    preview.value = file.value ? URL.createObjectURL(file.value) : null;
}

onBeforeUnmount(() => preview.value && URL.revokeObjectURL(preview.value));
</script>

<template>
    <div class="flex items-center gap-4">
        <span
            class="grid size-24 shrink-0 place-items-center overflow-hidden bg-secondary-container text-on-secondary-container"
            :class="round ? 'rounded-[3rem]' : 'rounded-lg'"
        >
            <img
                v-if="preview ?? current"
                :src="(preview ?? current)!"
                alt=""
                class="size-full bg-white"
                :class="round ? 'object-cover' : 'object-contain'"
            />
            <MdIcon v-else name="photo" />
        </span>
        <div class="min-w-0">
            <input
                :id="id"
                type="file"
                accept="image/jpeg,image/png,image/gif,image/webp"
                class="peer sr-only"
                :aria-describedby="`${id}-help`"
                @change="pick"
            />
            <label
                :for="id"
                class="state-layer inline-flex min-h-10 cursor-pointer items-center rounded-[1.25rem] border border-outline px-5 text-label peer-focus-visible:outline-3 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-secondary"
            >
                {{ preview ?? current ? 'Change photo' : 'Choose photo' }}
            </label>
            <p :id="`${id}-help`" class="mt-1 truncate text-body-sm" :class="error ? 'text-error' : 'text-on-surface-variant'">
                {{ error ?? file?.name ?? 'JPG, PNG, GIF or WebP up to 2 MB' }}
            </p>
        </div>
    </div>
</template>
