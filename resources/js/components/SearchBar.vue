<script setup lang="ts">
/**
 * Enter opens the instrument when the text is exactly one code, which is what
 * a barcode scanner produces. "live" also reports every pause in typing.
 */
import { router } from '@inertiajs/vue3';
import { onBeforeUnmount, onMounted, ref } from 'vue';
import { index } from '@/routes/instruments';
import MdIcon from './MdIcon.vue';
import MdIconButton from './MdIconButton.vue';

const props = defineProps<{ live?: boolean; term?: string }>();

const text = ref(props.term ?? '');
const input = ref<HTMLInputElement>();
let timer: number | undefined;

function visit(open: boolean) {
    window.clearTimeout(timer);
    const q = text.value.trim();

    router.get(
        index.url({ query: { q: q || undefined, open: open && q ? 1 : undefined } }),
        {},
        props.live ? { preserveState: true, preserveScroll: true, replace: true, showProgress: open } : {},
    );
}

function onInput() {
    if (!props.live) return;
    window.clearTimeout(timer);
    timer = window.setTimeout(() => visit(false), 250);
}

function clear() {
    text.value = '';
    input.value?.focus();
    if (props.live) visit(false);
}

function onSlash(event: KeyboardEvent) {
    const target = event.target as HTMLElement;

    if (event.key === '/' && !target.closest('input, textarea, select, [contenteditable], dialog')) {
        event.preventDefault();
        input.value?.select();
    }
}

onMounted(() => window.addEventListener('keydown', onSlash));
onBeforeUnmount(() => {
    window.clearTimeout(timer);
    window.removeEventListener('keydown', onSlash);
});
</script>

<template>
    <form
        role="search"
        class="flex h-14 items-center rounded-[1.75rem] bg-surface-container-highest pr-2 pl-5 transition-colors focus-within:bg-surface-container-lowest focus-within:outline-3 focus-within:outline-secondary"
        @submit.prevent="visit(true)"
    >
        <MdIcon name="barcode" class="text-on-surface-variant" />
        <input
            ref="input"
            v-model="text"
            type="search"
            enterkeyhint="search"
            autocomplete="off"
            aria-label="Search instruments"
            aria-keyshortcuts="/"
            placeholder="Scan a label or search"
            class="h-full min-w-0 flex-1 bg-transparent px-4 text-body-lg text-on-surface outline-none placeholder:text-on-surface-variant [&::-webkit-search-cancel-button]:hidden"
            @input="onInput"
        />
        <MdIconButton v-if="text" icon="close" label="Clear search" @click="clear" />
        <button
            type="submit"
            aria-label="Search"
            class="state-layer grid size-10 shrink-0 place-items-center rounded-[1.25rem] text-on-surface-variant"
        >
            <MdIcon name="search" />
        </button>
    </form>
</template>
