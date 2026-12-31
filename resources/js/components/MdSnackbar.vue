<script setup lang="ts">
import { router, usePage } from '@inertiajs/vue3';
import { onBeforeUnmount, onMounted } from 'vue';
import { useToast } from '@/composables/useToast';
import MdIcon from './MdIcon.vue';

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
        class="pointer-events-none fixed inset-x-4 bottom-24 z-50 flex justify-center md:bottom-6 print:hidden"
        role="status"
        aria-live="polite"
    >
        <Transition
            enter-active-class="transition duration-300 ease-decelerate"
            enter-from-class="translate-y-6 opacity-0"
            leave-active-class="transition duration-150 ease-accelerate"
            leave-to-class="opacity-0"
        >
            <div
                v-if="current"
                class="pointer-events-auto flex min-h-12 max-w-xl items-center gap-3 rounded-xs bg-inverse-surface py-1 pr-1 pl-4 text-body text-inverse-on-surface shadow-3"
            >
                <MdIcon :name="current.kind === 'error' ? 'error' : 'check'" size="1.25rem" />
                <span class="py-2">{{ current.message }}</span>
                <button
                    type="button"
                    aria-label="Dismiss"
                    class="state-layer grid size-10 shrink-0 place-items-center rounded-[1.25rem]"
                    @click="dismiss"
                >
                    <MdIcon name="close" size="1.25rem" />
                </button>
            </div>
        </Transition>
    </div>
</template>
