<script setup lang="ts">
/** A label above a bordered control, with a hint or an error below. */
import UiIcon from './UiIcon.vue';

defineProps<{ id: string; label: string; error?: string; hint?: string; optional?: boolean }>();
</script>

<template>
    <div class="min-w-0">
        <label :for="id" class="mb-1.5 block text-label">
            {{ label }}<span v-if="optional" class="font-normal text-muted"> (optional)</span>
        </label>
        <div
            class="relative rounded-md border bg-card transition-colors duration-150 focus-within:border-brand focus-within:outline-1 focus-within:outline-brand"
            :class="error ? 'border-danger' : 'border-field'"
        >
            <!-- 16px below desktop size: iOS zooms into smaller fields. -->
            <slot
                :described-by="error || hint ? `${id}-help` : undefined"
                control-class="block w-full min-h-10 rounded-md bg-transparent px-3 py-2 text-body-lg max-lg:text-[1rem] text-ink caret-brand outline-none"
            />
        </div>
        <p
            v-if="error || hint"
            :id="`${id}-help`"
            class="mt-1.5 flex gap-1 text-body-sm"
            :class="error ? 'text-danger' : 'text-muted'"
        >
            <UiIcon v-if="error" name="error" size="1rem" />{{ error ?? hint }}
        </p>
    </div>
</template>
