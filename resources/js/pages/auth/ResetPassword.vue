<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import UiButton from '@/components/UiButton.vue';
import UiTextField from '@/components/UiTextField.vue';
import { update } from '@/routes/password';

const props = defineProps<{ email: string; token: string }>();

const form = useForm({ token: props.token, email: props.email, password: '', password_confirmation: '' });
const submit = () => form.submit(update(), { onError: () => form.reset('password', 'password_confirmation') });
</script>

<template>
    <Head title="Choose a new password" />
    <h1 class="mb-6 text-center text-headline">Choose a new password</h1>
    <form class="grid gap-4" novalidate @submit.prevent="submit">
        <UiTextField v-model="form.email" label="Email" type="email" autocomplete="username" :error="form.errors.email" />
        <UiTextField
            v-model="form.password"
            label="New password"
            type="password"
            autocomplete="new-password"
            hint="At least 8 characters"
            autofocus
            :error="form.errors.password"
        />
        <UiTextField
            v-model="form.password_confirmation"
            label="Repeat new password"
            type="password"
            autocomplete="new-password"
        />
        <UiButton type="submit" class="mt-1 min-h-10" :disabled="form.processing">Save password</UiButton>
    </form>
</template>
