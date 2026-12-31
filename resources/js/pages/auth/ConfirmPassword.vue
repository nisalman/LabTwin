<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import MdButton from '@/components/MdButton.vue';
import MdTextField from '@/components/MdTextField.vue';
import { store } from '@/routes/password/confirm';

const form = useForm({ password: '' });
const submit = () => form.submit(store(), { onError: () => form.reset() });
</script>

<template>
    <Head title="Confirm your password" />
    <h1 class="mb-3 text-headline">Confirm your password</h1>
    <p class="mb-6 text-on-surface-variant">Security settings ask for it once more.</p>
    <form class="grid gap-4" novalidate @submit.prevent="submit">
        <MdTextField
            v-model="form.password"
            label="Password"
            type="password"
            autocomplete="current-password"
            autofocus
            :error="form.errors.password"
        />
        <MdButton type="submit" class="min-h-14 rounded-[1.75rem]!" :disabled="form.processing">Continue</MdButton>
    </form>
</template>
