<script setup lang="ts">
import { Link, router, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import BrandMark from '@/components/BrandMark.vue';
import MdButton from '@/components/MdButton.vue';
import MdIcon from '@/components/MdIcon.vue';
import MdSnackbar from '@/components/MdSnackbar.vue';
import PersonAvatar from '@/components/PersonAvatar.vue';
import SearchBar from '@/components/SearchBar.vue';
import { useBarcodeScanner } from '@/composables/useBarcodeScanner';
import type { Accent } from '@/lib/accent';
import type { IconName } from '@/lib/icons';
import { dashboard, imprint, locations, login, logout } from '@/routes';
import { index as instruments } from '@/routes/instruments';
import { edit as profile } from '@/routes/profile';
import { index as users } from '@/routes/users';

const page = usePage();
const user = computed(() => page.props.auth.user);
const path = computed(() => page.url.split('?')[0]);

interface Destination {
    label: string;
    icon: IconName;
    activeIcon: IconName;
    href: string;
    section: string;
    accent: Accent;
}

const destinations = computed<Destination[]>(() => {
    const find: Destination = {
        label: 'Instruments', icon: 'instrument', activeIcon: 'instrumentFill', href: instruments.url(), section: '/instruments', accent: 'magenta',
    };

    if (!user.value) return [find];

    return [
        { label: 'Overview', icon: 'overview', activeIcon: 'overviewFill', href: dashboard.url(), section: '/dashboard', accent: 'blue' },
        find,
        { label: 'Locations', icon: 'location', activeIcon: 'locationFill', href: locations.url(), section: '/locations', accent: 'green' },
        ...(user.value.isAdmin
            ? [{ label: 'Users', icon: 'users', activeIcon: 'usersFill', href: users.url(), section: '/users', accent: 'orange' } as Destination]
            : []),
        { label: 'Settings', icon: 'settings', activeIcon: 'settingsFill', href: profile.url(), section: '/settings', accent: 'violet' },
    ];
});

const isActive = (section: string) => path.value === section || path.value.startsWith(`${section}/`);

useBarcodeScanner((code) => router.visit(instruments.url({ query: { q: code, open: 1 } })));
</script>

<template>
    <a
        href="#content"
        class="fixed top-2 left-2 z-50 -translate-y-20 rounded-sm bg-inverse-surface px-4 py-3 text-label text-inverse-on-surface focus:translate-y-0"
    >
        Skip to content
    </a>

    <div class="min-h-dvh md:grid md:grid-cols-[6rem_1fr] lg:grid-cols-[15rem_1fr]">
        <!-- Navigation rail, expanded on large screens -->
        <aside class="sticky top-0 hidden h-dvh flex-col px-3 py-5 md:flex">
            <Link href="/" class="mb-8 rounded-sm px-5 max-lg:[&>span>span]:hidden" aria-label="LabTwin home">
                <BrandMark />
            </Link>
            <nav aria-label="Main" class="grid gap-1">
                <Link
                    v-for="item in destinations"
                    :key="item.section"
                    :href="item.href"
                    prefetch
                    :data-accent="item.accent"
                    :aria-current="isActive(item.section) ? 'page' : undefined"
                    class="group flex flex-col items-center gap-1 rounded-[1.75rem] py-1.5 text-label-sm text-on-surface-variant lg:state-layer lg:min-h-14 lg:flex-row lg:gap-3 lg:px-4 lg:text-label lg:aria-[current=page]:bg-accent-container lg:aria-[current=page]:text-on-accent-container"
                >
                    <span
                        class="grid h-8 w-14 place-items-center rounded-lg transition-colors group-hover:bg-on-surface/8 group-aria-[current=page]:bg-accent-container group-aria-[current=page]:text-on-accent-container lg:h-auto lg:w-auto lg:bg-transparent!"
                    >
                        <MdIcon :name="isActive(item.section) ? item.activeIcon : item.icon" />
                    </span>
                    {{ item.label }}
                </Link>
            </nav>

            <div class="mt-auto grid gap-3">
                <template v-if="user">
                    <div class="flex items-center gap-3 px-3 max-lg:justify-center max-lg:px-0">
                        <PersonAvatar :photo="user.photo" :initials="user.initials" :user-id="user.id" />
                        <div class="min-w-0 max-lg:hidden">
                            <p class="truncate text-label">{{ user.name }}</p>
                            <p class="truncate text-body-sm text-on-surface-variant">{{ user.email }}</p>
                        </div>
                    </div>
                    <Link
                        :href="logout()"
                        as="button"
                        class="state-layer flex min-h-10 items-center gap-3 rounded-[1.25rem] px-4 text-label text-on-surface-variant max-lg:flex-col max-lg:gap-1 max-lg:py-2 max-lg:text-label-sm"
                    >
                        <MdIcon name="logout" size="1.25rem" />Sign out
                    </Link>
                </template>
                <MdButton v-else :href="login.url()" variant="tonal" class="whitespace-nowrap max-lg:px-3!">Sign in</MdButton>
            </div>
        </aside>

        <div class="min-w-0 pb-24 md:py-3 md:pr-3 md:pb-3">
            <!-- Top bar on small screens -->
            <div class="flex items-center justify-between px-4 py-3 md:hidden">
                <Link href="/" aria-label="LabTwin home" class="rounded-sm"><BrandMark /></Link>
                <MdButton v-if="!user" :href="login.url()" variant="text">Sign in</MdButton>
                <Link v-else :href="profile.url()" aria-label="Your profile" class="rounded-[1.25rem]">
                    <PersonAvatar :photo="user.photo" :initials="user.initials" :user-id="user.id" />
                </Link>
            </div>

            <div class="mx-auto flex min-h-full max-w-[90rem] flex-col">
                <div v-if="path !== instruments.url()" class="mb-3 px-3 md:px-0">
                    <SearchBar class="max-w-2xl" />
                </div>
                <main id="content" tabindex="-1" class="flex-1 px-3 outline-none md:px-0"><slot /></main>
                <footer class="px-6 pt-4 text-body-sm text-on-surface-variant md:pb-1">
                    <Link :href="imprint.url()" class="underline-offset-2 hover:underline">Imprint</Link>
                </footer>
            </div>
        </div>
    </div>

    <!-- Navigation bar on small screens -->
    <nav
        v-if="user"
        aria-label="Main"
        class="fixed inset-x-0 bottom-0 z-40 flex bg-surface-container-high pb-[env(safe-area-inset-bottom)] md:hidden"
    >
        <Link
            v-for="item in destinations"
            :key="item.section"
            :href="item.href"
            :data-accent="item.accent"
                    :aria-current="isActive(item.section) ? 'page' : undefined"
            class="group flex min-w-0 flex-1 flex-col items-center gap-1 py-3 text-label-sm text-on-surface-variant aria-[current=page]:text-on-surface"
        >
            <span
                class="grid h-8 w-14 place-items-center rounded-lg transition-colors group-aria-[current=page]:bg-accent-container group-aria-[current=page]:text-on-accent-container"
            >
                <MdIcon :name="isActive(item.section) ? item.activeIcon : item.icon" />
            </span>
            {{ item.label }}
        </Link>
    </nav>

    <MdSnackbar />
</template>
