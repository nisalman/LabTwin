<script setup lang="ts">
import { onBeforeUnmount, ref, useId } from 'vue';
import UiIcon from './UiIcon.vue';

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
            class="grid size-20 shrink-0 place-items-center overflow-hidden border border-line bg-subtle text-muted"
            :class="round ? 'rounded-full' : 'rounded-md'"
        >
            <img
                v-if="preview ?? current"
                :src="(preview ?? current)!"
                alt=""
                class="size-full bg-white"
                :class="round ? 'object-cover' : 'object-contain'"
            />
            <UiIcon v-else name="photo" />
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
                class="inline-flex min-h-9 cursor-pointer items-center rounded-md border border-line bg-card px-3 text-label transition-colors duration-150 peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-brand hover:bg-subtle pointer-coarse:min-h-11"
            >
                {{ preview ?? current ? 'Change photo' : 'Choose photo' }}
            </label>
            <p :id="`${id}-help`" class="mt-1.5 truncate text-body-sm" :class="error ? 'text-danger' : 'text-muted'">
                {{ error ?? file?.name ?? 'JPG, PNG, GIF or WebP up to 2 MB' }}
            </p>
        </div>
    </div>
</template>
