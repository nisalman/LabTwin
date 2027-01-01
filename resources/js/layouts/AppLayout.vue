<script setup lang="ts">
import { Link, router, usePage } from '@inertiajs/vue3';
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';
import AccountMenu from '@/components/AccountMenu.vue';
import AppNav from '@/components/AppNav.vue';
import BrandMark from '@/components/BrandMark.vue';
import SearchBar from '@/components/SearchBar.vue';
import UiButton from '@/components/UiButton.vue';
import UiIconButton from '@/components/UiIconButton.vue';
import UiSnackbar from '@/components/UiSnackbar.vue';
import { useAppearance } from '@/composables/useAppearance';
import { useBarcodeScanner } from '@/composables/useBarcodeScanner';
import { imprint, login } from '@/routes';
import { index as instruments } from '@/routes/instruments';
import logo from '../../images/fraunhofer-ikts.png';

const page = usePage();
const user = computed(() => page.props.auth.user);
// The list of instruments has its own search field.
const onList = computed(() => page.url.split('?')[0] === instruments.url());

const { isDark, setAppearance } = useAppearance();

const collapsed = ref(localStorage.getItem('sidebar') === 'collapsed');

function toggleSidebar() {
    collapsed.value = !collapsed.value;
    localStorage.setItem('sidebar', collapsed.value ? 'collapsed' : 'open');
}

const drawer = ref<HTMLDialogElement>();
let stop = () => {};
onMounted(() => (stop = router.on('navigate', () => drawer.value?.close())));
onBeforeUnmount(() => stop());

useBarcodeScanner((code) => router.visit(instruments.url({ query: { q: code, open: 1 } })));
</script>

<template>
    <a
        href="#content"
        class="fixed top-2 left-2 z-50 -translate-y-20 rounded-md bg-solid px-4 py-3 text-label text-on-solid focus:translate-y-0"
    >
        Skip to content
    </a>

    <div class="flex min-h-dvh gap-3 p-3">
        <aside
            class="sticky top-3 flex h-[calc(100dvh-1.5rem)] shrink-0 flex-col rounded-md border border-line bg-card shadow-bar transition-[width] duration-200 ease-out max-lg:hidden"
            :class="collapsed ? 'w-16' : 'w-60'"
        >
            <div class="flex items-center border-b border-line py-3" :class="collapsed ? 'flex-col gap-2' : 'justify-between pr-3 pl-4'">
                <Link href="/" class="rounded-md" :class="collapsed && '[&>span>span]:hidden'" aria-label="LabTwin home"><BrandMark /></Link>
                <UiIconButton
                    icon="sidebar"
                    :label="collapsed ? 'Expand sidebar' : 'Collapse sidebar'"
                    :aria-expanded="!collapsed"
                    @click="toggleSidebar"
                />
            </div>
            <AppNav :collapsed class="flex-1 overflow-y-auto px-3 py-4" />
        </aside>

        <div class="flex min-w-0 flex-1 flex-col">
            <div class="z-30 -mt-3 bg-page pt-3 lg:sticky lg:top-0">
                <header class="flex min-h-[3.875rem] flex-wrap items-center gap-3 rounded-md border border-line bg-card p-2.5 shadow-bar">
                    <UiIconButton outlined icon="menu" label="Open menu" class="lg:hidden" @click="drawer?.showModal()" />
                    <Link href="/" class="rounded-md lg:hidden" aria-label="LabTwin home"><BrandMark /></Link>
                    <span class="rounded-md border border-line bg-white px-2 py-1 max-lg:hidden">
                        <img :src="logo" alt="Fraunhofer IKTS" class="h-7" />
                    </span>
                    <SearchBar v-if="!onList" class="max-md:order-last max-md:basis-full md:w-full md:max-w-md md:flex-1" />
                    <div class="ml-auto flex items-center gap-2">
                        <UiIconButton
                            outlined
                            :icon="isDark ? 'lightMode' : 'darkMode'"
                            :label="isDark ? 'Use light theme' : 'Use dark theme'"
                            @click="setAppearance(isDark ? 'light' : 'dark')"
                        />
                        <AccountMenu v-if="user" :user />
                        <UiButton v-else :href="login.url()">Sign in</UiButton>
                    </div>
                </header>
            </div>
            <main id="content" tabindex="-1" class="flex-1 outline-none"><slot /></main>
            <footer class="pt-4 text-center text-body-sm text-muted">
                <Link :href="imprint.url()" class="underline-offset-2 hover:underline">Imprint</Link>
            </footer>
        </div>
    </div>

    <dialog
        ref="drawer"
        aria-label="Menu"
        class="drawer m-0 h-dvh max-h-none w-[min(17rem,85vw)] border-r border-line bg-card text-ink"
        @click.self="drawer?.close()"
    >
        <div class="flex min-h-full flex-col p-3">
            <div class="mb-4 flex items-center justify-between border-b border-line pb-3">
                <BrandMark />
                <UiIconButton icon="close" label="Close menu" @click="drawer?.close()" />
            </div>
            <AppNav />
        </div>
    </dialog>

    <UiSnackbar />
</template>

<style scoped>
.drawer::backdrop {
    background: rgb(0 0 0 / 0.45);
}

.drawer[open] {
    animation: slide 200ms var(--ease-out);
}

@keyframes slide {
    from {
        transform: translateX(-100%);
    }
}
</style>
