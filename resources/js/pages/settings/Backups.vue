<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import ConfirmDelete, { type DeleteTarget } from '@/components/ConfirmDelete.vue';
import EmptyState from '@/components/EmptyState.vue';
import UiButton from '@/components/UiButton.vue';
import UiIcon from '@/components/UiIcon.vue';
import UiIconButton from '@/components/UiIconButton.vue';
import PageHeader from '@/components/PageHeader.vue';
import { formatDateTime } from '@/lib/format';
import { destroy, show, store } from '@/routes/backups';

defineProps<{ backups: { name: string; size: string; created_at: string }[] }>();

const form = useForm({});
const deleting = ref<DeleteTarget | null>(null);
</script>

<template>
    <PageHeader title="Backups">
        <UiButton icon="add" :disabled="form.processing" @click="form.submit(store(), { preserveScroll: true })">
            {{ form.processing ? 'Creating backup' : 'Create backup' }}
        </UiButton>
    </PageHeader>

    <section class="card">
        <p class="max-w-prose text-muted">
            A backup is a copy of the database. Uploaded photos are not included.
        </p>

        <EmptyState v-if="!backups.length" icon="backup" title="No backups yet">
            Create one before larger changes, and download it to keep a copy off this server.
        </EmptyState>

        <ul v-else class="mt-4">
            <li
                v-for="backup in backups"
                :key="backup.name"
                class="flex items-center gap-2 border-t border-line py-3"
            >
                <div class="mr-auto min-w-0">
                    <p class="text-title">{{ formatDateTime(backup.created_at) }}</p>
                    <p class="truncate text-body text-muted">{{ backup.name }}, {{ backup.size }}</p>
                </div>
                <a
                    :href="show.url(backup.name)"
                    :aria-label="`Download ${backup.name}`"
                    title="Download"
                    class="inline-grid size-8 shrink-0 place-items-center rounded-md border border-line bg-card text-muted transition-colors duration-150 hover:bg-subtle hover:text-ink pointer-coarse:size-11"
                >
                    <UiIcon name="download" size="1.125rem" />
                </a>
                <UiIconButton
                    outlined
                    icon="delete"
                    :label="`Delete ${backup.name}`"
                    @click="deleting = { name: backup.name, url: destroy.url(backup.name) }"
                />
            </li>
        </ul>

        <ConfirmDelete v-model="deleting" />
    </section>
</template>
