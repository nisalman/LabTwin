<script setup lang="ts">
/** The links of the sidebar, also shown in the drawer on small screens. */
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import type { IconName } from '@/lib/icons';
import { appearance, dashboard, locations, security } from '@/routes';
import { index as backups } from '@/routes/backups';
import { edit as imprint } from '@/routes/imprint';
import { index as instruments } from '@/routes/instruments';
import { edit as profile } from '@/routes/profile';
import { index as users } from '@/routes/users';
import UiIcon from './UiIcon.vue';

defineProps<{ collapsed?: boolean }>();

const page = usePage();
const user = computed(() => page.props.auth.user);

interface Item {
    label: string;
    icon: IconName;
    href: string;
}

const groups = computed<{ title: string; items: Item[] }[]>(() => {
    const find: Item = { label: 'Instruments', icon: 'instrument', href: instruments.url() };

    if (!user.value) return [{ title: 'Main', items: [find] }];

    return [
        {
            title: 'Main',
            items: [
                { label: 'Overview', icon: 'overview', href: dashboard.url() },
                find,
                { label: 'Locations', icon: 'location', href: locations.url() },
            ],
        },
        ...(user.value.isAdmin
            ? [
                  {
                      title: 'Administration',
                      items: [
                          { label: 'Users', icon: 'users', href: users.url() },
                          { label: 'Imprint', icon: 'imprint', href: imprint.url() },
                          { label: 'Backups', icon: 'backup', href: backups.url() },
                      ] as Item[],
                  },
              ]
            : []),
        {
            title: 'Your account',
            items: [
                { label: 'Profile', icon: 'person', href: profile.url() },
                { label: 'Security', icon: 'security', href: security.url() },
                { label: 'Appearance', icon: 'palette', href: appearance.url() },
            ],
        },
    ];
});

const path = computed(() => page.url.split('?')[0]);
const isActive = (href: string) => path.value === href || path.value.startsWith(`${href}/`);
</script>

<template>
    <nav aria-label="Main" class="grid content-start gap-5">
        <section v-for="group in groups" :key="group.title">
            <h2 class="mb-1.5 px-1 text-label" :class="collapsed && 'sr-only'">{{ group.title }}</h2>
            <ul class="grid gap-1">
                <li v-for="item in group.items" :key="item.href">
                    <Link
                        :href="item.href"
                        prefetch
                        :title="collapsed ? item.label : undefined"
                        :aria-current="isActive(item.href) ? 'page' : undefined"
                        class="flex min-h-8 items-center gap-2.5 rounded-md px-2.5 text-body-lg font-medium transition-colors duration-150 hover:bg-subtle aria-[current=page]:bg-solid aria-[current=page]:text-on-solid pointer-coarse:min-h-11"
                        :class="collapsed && 'justify-center'"
                    >
                        <UiIcon :name="item.icon" size="1.125rem" />
                        <span :class="collapsed && 'sr-only'">{{ item.label }}</span>
                    </Link>
                </li>
            </ul>
        </section>
    </nav>
</template>
