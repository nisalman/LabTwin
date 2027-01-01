<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import UiButton from '@/components/UiButton.vue';
import UiTextField from '@/components/UiTextField.vue';
import { login } from '@/routes';
import { store } from '@/routes/register';

const form = useForm({ name: '', lname: '', email: '', password: '', password_confirmation: '' });
const submit = () => form.submit(store(), { onError: () => form.reset('password', 'password_confirmation') });
</script>

<template>
    <Head title="Create account" />
    <h1 class="mb-6 text-center text-headline">Create account</h1>
    <form class="grid gap-4" novalidate @submit.prevent="submit">
        <UiTextField v-model="form.name" label="First name" autocomplete="given-name" autofocus :error="form.errors.name" />
        <UiTextField v-model="form.lname" label="Last name" autocomplete="family-name" :error="form.errors.lname" />
        <UiTextField v-model="form.email" label="Email" type="email" autocomplete="username" :error="form.errors.email" />
        <UiTextField
            v-model="form.password"
            label="Password"
            type="password"
            autocomplete="new-password"
            hint="At least 8 characters"
            :error="form.errors.password"
        />
        <UiTextField
            v-model="form.password_confirmation"
            label="Repeat password"
            type="password"
            autocomplete="new-password"
        />
        <UiButton type="submit" class="mt-1 min-h-10" :disabled="form.processing">Create account</UiButton>
    </form>
    <p class="mt-5 text-center text-body-lg">
        Already registered?
        <Link :href="login.url()" class="text-brand underline underline-offset-2">Sign in</Link>
    </p>
</template>
