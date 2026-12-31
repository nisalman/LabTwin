<script setup lang="ts">
import { Head, Link, useForm } from '@inertiajs/vue3';
import MdButton from '@/components/MdButton.vue';
import MdTextField from '@/components/MdTextField.vue';
import { login } from '@/routes';
import { email } from '@/routes/password';

defineProps<{ status?: string }>();

const form = useForm({ email: '' });
</script>

<template>
    <Head title="Reset password" />
    <h1 class="mb-3 text-headline">Reset password</h1>
    <p class="mb-6 text-on-surface-variant">Enter your email address. We send you a link to choose a new password.</p>
    <p v-if="status" role="status" class="mb-4 rounded-md bg-primary-container p-4 text-body text-on-primary-container">
        {{ status }}
    </p>
    <form class="grid gap-4" novalidate @submit.prevent="form.submit(email())">
        <MdTextField v-model="form.email" label="Email" type="email" autocomplete="username" autofocus :error="form.errors.email" />
        <MdButton type="submit" class="min-h-14 rounded-[1.75rem]!" :disabled="form.processing">Send link</MdButton>
    </form>
    <p class="mt-6 text-body">
        <Link :href="login.url()" class="text-primary underline underline-offset-2">Back to sign in</Link>
    </p>
</template>
