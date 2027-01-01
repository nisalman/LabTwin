<script setup lang="ts">
import { usePage } from '@inertiajs/vue3';
import { ref } from 'vue';
import ConfirmDelete, { type DeleteTarget } from '@/components/ConfirmDelete.vue';
import UiBadge from '@/components/UiBadge.vue';
import UiButton from '@/components/UiButton.vue';
import UiIconButton from '@/components/UiIconButton.vue';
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
    <PageHeader title="Users">
        <UiButton icon="add" :href="create.url()">Add user</UiButton>
    </PageHeader>

    <section class="card">
        <table class="data-table">
            <thead class="max-md:sr-only">
                <tr>
                    <th>Name</th>
                    <th class="max-lg:hidden">Email</th>
                    <th class="max-md:hidden">Position</th>
                    <th class="max-sm:hidden">Role</th>
                    <th><span class="sr-only">Actions</span></th>
                </tr>
            </thead>
            <tbody>
                <tr v-for="user in users" :key="user.id">
                    <td>
                        <div class="flex items-center gap-3">
                            <PersonAvatar :photo="user.photo" :initials="user.initials" :user-id="user.id" />
                            <div class="min-w-0">
                                <p class="text-title wrap-anywhere">{{ user.full_name }}{{ user.id === me ? ' (you)' : '' }}</p>
                                <p class="text-body text-muted wrap-anywhere lg:hidden">{{ user.email }}</p>
                                <p class="text-body text-muted sm:hidden">{{ user.role.label }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="text-muted max-lg:hidden">{{ user.email }}</td>
                    <td class="text-muted max-md:hidden">{{ user.position }}</td>
                    <td class="max-sm:hidden">
                        <UiBadge :tone="user.role.label === 'Admin' ? 'success' : 'neutral'">{{ user.role.label }}</UiBadge>
                    </td>
                    <td class="w-0">
                        <div class="flex justify-end gap-1">
                            <UiIconButton outlined icon="edit" :label="`Edit ${user.full_name}`" :href="edit.url(user.id)" />
                            <UiIconButton
                                outlined
                                icon="delete"
                                :label="`Delete ${user.full_name}`"
                                :class="user.id === me && 'invisible'"
                                @click="askDelete(user)"
                            />
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
        <ConfirmDelete v-model="deleting" />
    </section>
</template>
