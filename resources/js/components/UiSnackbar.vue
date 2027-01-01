<script setup lang="ts">
import { router, usePage } from '@inertiajs/vue3';
import { onBeforeUnmount, onMounted } from 'vue';
import { useToast } from '@/composables/useToast';
import UiIcon from './UiIcon.vue';

const { current, show, dismiss } = useToast();
let stop = () => {};

onMounted(() => {
    const initial = usePage().flash.toast;
    if (initial) show(initial);

    stop = router.on('flash', (event) => {
        if (event.detail.flash.toast) show(event.detail.flash.toast);
    });
});
onBeforeUnmount(() => stop());
</script>

<template>
    <div
        class="pointer-events-none fixed inset-x-4 bottom-4 z-50 flex justify-center lg:bottom-6 print:hidden"
        role="status"
        aria-live="polite"
    >
        <Transition
            enter-active-class="transition duration-300 ease-out"
            enter-from-class="translate-y-6 opacity-0"
            leave-active-class="transition duration-150 ease-out"
            leave-to-class="opacity-0"
        >
            <div
                v-if="current"
                class="pointer-events-auto flex max-w-xl items-center gap-3 rounded-md bg-solid py-1.5 pr-1.5 pl-4 text-body-lg text-on-solid shadow-float"
            >
                <UiIcon :name="current.kind === 'error' ? 'error' : 'check'" size="1.25rem" />
                <span class="py-1">{{ current.message }}</span>
                <button
                    type="button"
                    aria-label="Dismiss"
                    class="grid size-8 shrink-0 place-items-center rounded-md hover:bg-on-solid/15 pointer-coarse:size-11"
                    @click="dismiss"
                >
                    <UiIcon name="close" size="1.25rem" />
                </button>
            </div>
        </Transition>
    </div>
</template>
