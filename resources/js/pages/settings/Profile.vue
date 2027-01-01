<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import UiButton from '@/components/UiButton.vue';
import PageHeader from '@/components/PageHeader.vue';
import ProfileFields, { profileData } from '@/components/ProfileFields.vue';
import { update } from '@/routes/profile';
import type { User } from '@/types';

const props = defineProps<{ user: User }>();
const form = useForm(profileData(props.user));

// PHP only reads uploaded files from POST, so the update says PUT in a field.
const submit = () =>
    form
        .transform((data) => ({ ...data, _method: 'put' }))
        .post(update.url(), { preserveScroll: true, onSuccess: () => form.reset('photo') });
</script>

<template>
    <PageHeader title="Profile" />

    <section class="card">
        <form class="max-w-2xl" novalidate @submit.prevent="submit">
            <ProfileFields :form="form" :user="user" />
            <UiButton type="submit" class="mt-6" :disabled="form.processing">Save changes</UiButton>
        </form>
    </section>
</template>
