<script setup lang="ts">
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import MdIcon from '@/components/MdIcon.vue';
import type { IconName } from '@/lib/icons';
import { appearance, logout, security } from '@/routes';
import { index as backups } from '@/routes/backups';
import { edit as imprint } from '@/routes/imprint';
import { edit as profile } from '@/routes/profile';

const page = usePage();

const sections = computed<{ label: string; icon: IconName; href: string }[]>(() => [
    { label: 'Profile', icon: 'person', href: profile.url() },
    { label: 'Security', icon: 'security', href: security.url() },
    { label: 'Appearance', icon: 'palette', href: appearance.url() },
    ...(page.props.auth.user?.isAdmin
        ? [
              { label: 'Imprint', icon: 'imprint' as const, href: imprint.url() },
              { label: 'Backups', icon: 'backup' as const, href: backups.url() },
          ]
        : []),
]);
</script>

<template>
    <div class="grid gap-3 lg:grid-cols-[15rem_1fr]">
        <nav aria-label="Settings" class="flex flex-wrap content-start gap-1 lg:flex-col lg:pt-3">
            <Link
                v-for="item in sections"
                :key="item.href"
                :href="item.href"
                :aria-current="page.url.startsWith(item.href) ? 'page' : undefined"
                class="state-layer flex min-h-10 items-center gap-2 rounded-[1.5rem] px-3 lg:min-h-12 lg:gap-3 lg:px-4 text-label text-on-surface-variant aria-[current=page]:bg-secondary-container aria-[current=page]:text-on-secondary-container"
            >
                <MdIcon :name="item.icon" size="1.25rem" />{{ item.label }}
            </Link>
            <Link
                :href="logout()"
                as="button"
                class="state-layer flex min-h-10 items-center gap-2 rounded-[1.5rem] px-3 lg:min-h-12 lg:gap-3 lg:px-4 text-label text-on-surface-variant md:hidden"
            >
                <MdIcon name="logout" size="1.25rem" />Sign out
            </Link>
        </nav>
        <div class="pane min-w-0"><slot /></div>
    </div>
</template>
