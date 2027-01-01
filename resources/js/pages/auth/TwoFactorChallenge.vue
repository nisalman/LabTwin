<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import UiButton from '@/components/UiButton.vue';
import UiTextField from '@/components/UiTextField.vue';
import { store } from '@/routes/two-factor/login';

const recovery = ref(false);
const form = useForm({ code: '', recovery_code: '' });

function toggle() {
    recovery.value = !recovery.value;
    form.reset();
    form.clearErrors();
}
</script>

<template>
    <Head title="Enter your code" />
    <h1 class="mb-3 text-center text-headline">Enter your code</h1>
    <p class="-mt-1 mb-6 text-center text-muted">
        {{ recovery ? 'Use one of the recovery codes you saved.' : 'Open your authenticator app and enter the code for LabTwin.' }}
    </p>
    <form class="grid gap-4" novalidate @submit.prevent="form.submit(store(), { onError: () => form.reset() })">
        <UiTextField
            v-if="recovery"
            v-model="form.recovery_code"
            label="Recovery code"
            autocomplete="one-time-code"
            autofocus
            :error="form.errors.recovery_code"
        />
        <UiTextField
            v-else
            v-model="form.code"
            label="6-digit code"
            inputmode="numeric"
            autocomplete="one-time-code"
            autofocus
            :error="form.errors.code"
        />
        <UiButton type="submit" class="mt-1 min-h-10" :disabled="form.processing">Sign in</UiButton>
        <UiButton variant="text" @click="toggle">
            {{ recovery ? 'Use the authenticator app' : 'Use a recovery code' }}
        </UiButton>
    </form>
</template>
