<script setup lang="ts">
import { onMounted, ref, useId, watch } from 'vue';

defineProps<{ title: string }>();

const open = defineModel<boolean>('open', { required: true });
const dialog = ref<HTMLDialogElement>();
const titleId = useId();

const sync = () => (open.value ? dialog.value?.showModal() : dialog.value?.close());
onMounted(() => open.value && sync());
watch(open, sync);
</script>

<template>
    <dialog
        ref="dialog"
        :aria-labelledby="titleId"
        class="md-dialog m-auto w-[min(35rem,calc(100vw-2rem))] rounded-xl bg-surface-container-high p-6 text-on-surface shadow-3"
        @close="open = false"
        @mousedown.self="open = false"
    >
        <template v-if="open">
            <h2 :id="titleId" class="mb-4 text-headline-sm">{{ title }}</h2>
            <slot />
        </template>
    </dialog>
</template>

<style scoped>
.md-dialog::backdrop {
    background: var(--color-scrim);
    opacity: 0.4;
}

.md-dialog[open] {
    animation: enter 300ms var(--ease-decelerate);
}

@keyframes enter {
    from {
        opacity: 0;
        transform: translateY(-1.5rem) scaleY(0.94);
        transform-origin: top;
    }
}
</style>
