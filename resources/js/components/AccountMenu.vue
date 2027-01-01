<script setup lang="ts">
import { Link, router } from '@inertiajs/vue3';
import { onBeforeUnmount, onMounted, ref } from 'vue';
import { logout } from '@/routes';
import { edit as profile } from '@/routes/profile';
import type { AuthUser } from '@/types';
import PersonAvatar from './PersonAvatar.vue';
import UiIcon from './UiIcon.vue';

defineProps<{ user: AuthUser }>();

const open = ref(false);
const root = ref<HTMLElement>();
const trigger = ref<HTMLButtonElement>();

const closeOutside = (event: Event) => {
    if (!root.value?.contains(event.target as Node)) open.value = false;
};

function closeOnEscape() {
    if (!open.value) return;
    open.value = false;
    trigger.value?.focus();
}

let stop = () => {};

onMounted(() => {
    document.addEventListener('pointerdown', closeOutside);
    document.addEventListener('focusin', closeOutside);
    stop = router.on('navigate', () => (open.value = false));
});
onBeforeUnmount(() => {
    document.removeEventListener('pointerdown', closeOutside);
    document.removeEventListener('focusin', closeOutside);
    stop();
});

const item =
    'flex min-h-9 w-full items-center gap-2.5 rounded-md px-2.5 text-body-lg transition-colors duration-150 hover:bg-subtle pointer-coarse:min-h-11';
</script>

<template>
    <div ref="root" class="relative" @keydown.esc="closeOnEscape">
        <button
            ref="trigger"
            type="button"
            aria-label="Your account"
            :aria-expanded="open"
            class="block rounded-full"
            @click="open = !open"
        >
            <PersonAvatar :photo="user.photo" :initials="user.initials" :user-id="user.id" />
        </button>
        <div v-if="open" class="absolute top-full right-0 z-40 mt-2 w-60 rounded-md border border-line bg-card p-1.5 shadow-float">
            <div class="mb-1.5 border-b border-line px-2.5 pt-1 pb-2.5">
                <p class="truncate text-title">{{ user.name }}</p>
                <p class="truncate text-body text-muted">{{ user.email }}</p>
            </div>
            <Link :href="profile.url()" :class="item"><UiIcon name="person" size="1.125rem" />Your profile</Link>
            <Link :href="logout()" as="button" :class="item"><UiIcon name="logout" size="1.125rem" />Sign out</Link>
        </div>
    </div>
</template>
