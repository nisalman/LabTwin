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
        class="ui-dialog m-auto w-[min(30rem,calc(100vw-2rem))] rounded-lg border border-line bg-card p-5 text-ink shadow-float"
        @close="open = false"
        @mousedown.self="open = false"
    >
        <template v-if="open">
            <h2 :id="titleId" class="mb-4 text-title-lg">{{ title }}</h2>
            <slot />
        </template>
    </dialog>
</template>

<style scoped>
.ui-dialog::backdrop {
    background: rgb(0 0 0 / 0.45);
}

.ui-dialog[open] {
    animation: enter 200ms var(--ease-out);
}

@keyframes enter {
    from {
        opacity: 0;
        transform: translateY(-0.75rem);
    }
}
</style>
