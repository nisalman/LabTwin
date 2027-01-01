<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import UiButton from '@/components/UiButton.vue';
import UiTextField from '@/components/UiTextField.vue';
import { login } from '@/routes';
import { email } from '@/routes/password';

defineProps<{ status?: string }>();

const form = useForm({ email: '' });
</script>

<template>
    <Head title="Reset password" />
    <h1 class="mb-3 text-center text-headline">Reset password</h1>
    <p class="-mt-1 mb-6 text-center text-muted">Enter your email address. We send you a link to choose a new password.</p>
    <p v-if="status" role="status" class="mb-4 rounded-md bg-success-soft p-3 text-body text-success-ink">
        {{ status }}
    </p>
    <form class="grid gap-4" novalidate @submit.prevent="form.submit(email())">
        <UiTextField v-model="form.email" label="Email" type="email" autocomplete="username" autofocus :error="form.errors.email" />
        <UiButton type="submit" class="mt-1 min-h-10" :disabled="form.processing">Send link</UiButton>
    </form>
    <p class="mt-5 text-center text-body-lg">
        <Link :href="login.url()" class="text-brand underline underline-offset-2">Back to sign in</Link>
    </p>
</template>
