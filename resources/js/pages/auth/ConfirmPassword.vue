<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import UiButton from '@/components/UiButton.vue';
import UiTextField from '@/components/UiTextField.vue';
import { store } from '@/routes/password/confirm';

const form = useForm({ password: '' });
const submit = () => form.submit(store(), { onError: () => form.reset() });
</script>

<template>
    <Head title="Confirm your password" />
    <h1 class="mb-3 text-center text-headline">Confirm your password</h1>
    <p class="-mt-1 mb-6 text-center text-muted">Security settings ask for it once more.</p>
    <form class="grid gap-4" novalidate @submit.prevent="submit">
        <UiTextField
            v-model="form.password"
            label="Password"
            type="password"
            autocomplete="current-password"
            autofocus
            :error="form.errors.password"
        />
        <UiButton type="submit" class="mt-1 min-h-10" :disabled="form.processing">Continue</UiButton>
    </form>
</template>
