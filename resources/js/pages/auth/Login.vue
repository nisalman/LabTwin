<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import MdButton from '@/components/MdButton.vue';
import MdTextField from '@/components/MdTextField.vue';
import { register } from '@/routes';
import { store } from '@/routes/login';
import { request } from '@/routes/password';

defineProps<{ status?: string }>();

const form = useForm({ email: '', password: '', remember: false });
const submit = () => form.submit(store(), { onError: () => form.reset('password') });
</script>

<template>
    <Head title="Sign in" />
    <h1 class="mb-6 text-headline">Sign in</h1>
    <p v-if="status" role="status" class="mb-4 rounded-md bg-primary-container p-4 text-body text-on-primary-container">
        {{ status }}
    </p>
    <form class="grid gap-4" novalidate @submit.prevent="submit">
        <MdTextField v-model="form.email" label="Email" type="email" autocomplete="username" autofocus :error="form.errors.email" />
        <MdTextField
            v-model="form.password"
            label="Password"
            type="password"
            autocomplete="current-password"
            :error="form.errors.password"
        />
        <div class="flex flex-wrap items-center justify-between gap-2">
            <label class="flex min-h-10 cursor-pointer items-center gap-3 text-body">
                <input v-model="form.remember" type="checkbox" class="size-[1.125rem] accent-primary" />Stay signed in
            </label>
            <Link :href="request.url()" class="text-body text-primary underline underline-offset-2">Forgot password?</Link>
        </div>
        <MdButton type="submit" class="min-h-14 rounded-[1.75rem]!" :disabled="form.processing">Sign in</MdButton>
    </form>
    <p class="mt-6 text-body">
        No account yet?
        <Link :href="register.url()" class="text-primary underline underline-offset-2">Create one</Link>
    </p>
</template>
