<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import MdButton from '@/components/MdButton.vue';
import MdTextField from '@/components/MdTextField.vue';
import { login } from '@/routes';
import { store } from '@/routes/register';

const form = useForm({ name: '', lname: '', email: '', password: '', password_confirmation: '' });
const submit = () => form.submit(store(), { onError: () => form.reset('password', 'password_confirmation') });
</script>

<template>
    <Head title="Create account" />
    <h1 class="mb-6 text-headline">Create account</h1>
    <form class="grid gap-4" novalidate @submit.prevent="submit">
        <MdTextField v-model="form.name" label="First name" autocomplete="given-name" autofocus :error="form.errors.name" />
        <MdTextField v-model="form.lname" label="Last name" autocomplete="family-name" :error="form.errors.lname" />
        <MdTextField v-model="form.email" label="Email" type="email" autocomplete="username" :error="form.errors.email" />
        <MdTextField
            v-model="form.password"
            label="Password"
            type="password"
            autocomplete="new-password"
            hint="At least 8 characters"
            :error="form.errors.password"
        />
        <MdTextField
            v-model="form.password_confirmation"
            label="Repeat password"
            type="password"
            autocomplete="new-password"
        />
        <MdButton type="submit" class="min-h-14 rounded-[1.75rem]!" :disabled="form.processing">Create account</MdButton>
    </form>
    <p class="mt-6 text-body">
        Already registered?
        <Link :href="login.url()" class="text-primary underline underline-offset-2">Sign in</Link>
    </p>
</template>
