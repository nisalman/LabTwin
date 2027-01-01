<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import UiButton from '@/components/UiButton.vue';
import UiTextField from '@/components/UiTextField.vue';
import { register } from '@/routes';
import { store } from '@/routes/login';
import { request } from '@/routes/password';

defineProps<{ status?: string }>();

const form = useForm({ email: '', password: '', remember: false });
const submit = () => form.submit(store(), { onError: () => form.reset('password') });
</script>

<template>
    <Head title="Sign in" />
    <h1 class="mb-6 text-center text-headline">Sign in</h1>
    <p v-if="status" role="status" class="mb-4 rounded-md bg-success-soft p-3 text-body text-success-ink">
        {{ status }}
    </p>
    <form class="grid gap-4" novalidate @submit.prevent="submit">
        <UiTextField v-model="form.email" label="Email" type="email" autocomplete="username" autofocus :error="form.errors.email" />
        <UiTextField
            v-model="form.password"
            label="Password"
            type="password"
            autocomplete="current-password"
            :error="form.errors.password"
        />
        <div class="flex flex-wrap items-center justify-between gap-2">
            <label class="flex min-h-9 cursor-pointer items-center gap-2 text-body-lg">
                <input v-model="form.remember" type="checkbox" class="size-4 accent-brand" />Stay signed in
            </label>
            <Link :href="request.url()" class="text-body-lg text-brand underline underline-offset-2">Forgot password?</Link>
        </div>
        <UiButton type="submit" class="mt-1 min-h-10" :disabled="form.processing">Sign in</UiButton>
    </form>
    <p class="mt-5 text-center text-body-lg">
        No account yet?
        <Link :href="register.url()" class="text-brand underline underline-offset-2">Create one</Link>
    </p>
</template>
