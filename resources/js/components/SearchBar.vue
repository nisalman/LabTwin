<script setup lang="ts">
/**
 * Enter opens the instrument when the text is exactly one code, which is what
 * a barcode scanner produces. "live" also reports every pause in typing.
 */
import { router } from '@inertiajs/vue3';
import { onBeforeUnmount, onMounted, ref } from 'vue';
import { index } from '@/routes/instruments';
import UiIcon from './UiIcon.vue';
import UiIconButton from './UiIconButton.vue';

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
        class="flex h-10 items-center rounded-md border border-field bg-card pr-1 pl-3 transition-colors duration-150 focus-within:border-brand focus-within:outline-1 focus-within:outline-brand pointer-coarse:h-12"
        @submit.prevent="visit(true)"
    >
        <UiIcon name="barcode" class="text-muted" />
        <input
            ref="input"
            v-model="text"
            type="search"
            enterkeyhint="search"
            autocomplete="off"
            aria-label="Search instruments"
            aria-keyshortcuts="/"
            placeholder="Scan a label or search"
            class="h-full min-w-0 flex-1 bg-transparent px-3 text-body-lg text-ink outline-none placeholder:text-muted max-lg:text-[1rem] [&::-webkit-search-cancel-button]:hidden"
            @input="onInput"
        />
        <UiIconButton v-if="text" icon="close" label="Clear search" @click="clear" />
        <button
            type="submit"
            aria-label="Search"
            class="grid size-8 shrink-0 place-items-center rounded-md text-muted transition-colors duration-150 hover:bg-subtle hover:text-ink pointer-coarse:size-11"
        >
            <UiIcon name="search" size="1.125rem" />
        </button>
    </form>
</template>
