<script setup lang="ts">
/** The frame of a Material filled text field: label, supporting text, error. */
import MdIcon from './MdIcon.vue';

defineProps<{ id: string; label: string; error?: string; hint?: string; optional?: boolean }>();
</script>

<template>
    <div class="min-w-0">
        <div
            class="relative rounded-t-xs border-b bg-surface-container-highest transition-colors duration-150 focus-within:border-primary focus-within:shadow-[inset_0_-2px_0_var(--color-primary)]"
            :class="
                error
                    ? 'border-error shadow-[inset_0_-1px_0_var(--color-error)]'
                    : 'border-on-surface-variant hover:bg-surface-container-high'
            "
        >
            <label
                :for="id"
                class="pointer-events-none absolute top-2 left-4 text-body-sm"
                :class="error ? 'text-error' : 'text-on-surface-variant'"
            >
                {{ label }}<span v-if="optional"> (optional)</span>
            </label>
            <slot
                :described-by="error || hint ? `${id}-help` : undefined"
                control-class="block w-full min-h-14 rounded-t-xs bg-transparent px-4 pt-6 pb-2 text-body-lg text-on-surface caret-primary outline-none"
            />
        </div>
        <p
            v-if="error || hint"
            :id="`${id}-help`"
            class="mt-1 flex gap-1 px-4 text-body-sm"
            :class="error ? 'text-error' : 'text-on-surface-variant'"
        >
            <MdIcon v-if="error" name="error" size="1rem" />{{ error ?? hint }}
        </p>
    </div>
</template>
