<script setup lang="ts">
import { usePage } from '@inertiajs/vue3';
import { ref } from 'vue';
import ConfirmDelete, { type DeleteTarget } from '@/components/ConfirmDelete.vue';
import MdButton from '@/components/MdButton.vue';
import MdIconButton from '@/components/MdIconButton.vue';
import PageHeader from '@/components/PageHeader.vue';
import PersonAvatar from '@/components/PersonAvatar.vue';
import { create, destroy, edit } from '@/routes/users';
import type { User } from '@/types';

defineProps<{ users: User[] }>();

const me = usePage().props.auth.user!.id;
const deleting = ref<DeleteTarget | null>(null);

const askDelete = (user: User) =>
    (deleting.value = {
        name: user.full_name,
        url: destroy.url(user.id),
        consequence: 'They can no longer sign in. This cannot be undone.',
    });
</script>

<template>
    <section class="pane">
        <PageHeader title="Users">
            <MdButton icon="add" :href="create.url()">Add user</MdButton>
        </PageHeader>
        <ul>
            <li
                v-for="user in users"
                :key="user.id"
                class="grid grid-cols-[auto_1fr_auto] items-center gap-x-4 border-t border-outline-variant py-3 first:border-0 md:grid-cols-[auto_2fr_2fr_6rem_auto]"
            >
                <PersonAvatar :photo="user.photo" :initials="user.initials" :user-id="user.id" />
                <div class="min-w-0">
                    <p class="truncate text-title">{{ user.full_name }}{{ user.id === me ? ' (you)' : '' }}</p>
                    <p class="truncate text-body text-on-surface-variant">{{ user.email }}</p>
                    <p class="text-body text-on-surface-variant md:hidden">{{ user.role.label }}</p>
                </div>
                <p class="truncate text-body text-on-surface-variant max-md:hidden">{{ user.position }}</p>
                <p class="max-md:hidden">
                    <span
                        class="inline-flex h-7 items-center rounded-sm px-3 text-label-sm"
                        :class="
                            user.role.label === 'Admin'
                                ? 'bg-tertiary-container text-on-tertiary-container'
                                : 'border border-outline-variant text-on-surface-variant'
                        "
                    >
                        {{ user.role.label }}
                    </span>
                </p>
                <div class="flex">
                    <MdIconButton icon="edit" :label="`Edit ${user.full_name}`" :href="edit.url(user.id)" />
                    <MdIconButton
                        icon="delete"
                        :label="`Delete ${user.full_name}`"
                        :class="user.id === me && 'invisible'"
                        @click="askDelete(user)"
                    />
                </div>
            </li>
        </ul>
        <ConfirmDelete v-model="deleting" />
    </section>
</template>
