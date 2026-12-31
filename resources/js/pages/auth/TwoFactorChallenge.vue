<script setup lang="ts">
import { Head, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import MdButton from '@/components/MdButton.vue';
import MdTextField from '@/components/MdTextField.vue';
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
    <h1 class="mb-3 text-headline">Enter your code</h1>
    <p class="mb-6 text-on-surface-variant">
        {{ recovery ? 'Use one of the recovery codes you saved.' : 'Open your authenticator app and enter the code for LabTwin.' }}
    </p>
    <form class="grid gap-4" novalidate @submit.prevent="form.submit(store(), { onError: () => form.reset() })">
        <MdTextField
            v-if="recovery"
            v-model="form.recovery_code"
            label="Recovery code"
            autocomplete="one-time-code"
            autofocus
            :error="form.errors.recovery_code"
        />
        <MdTextField
            v-else
            v-model="form.code"
            label="6-digit code"
            inputmode="numeric"
            autocomplete="one-time-code"
            autofocus
            :error="form.errors.code"
        />
        <MdButton type="submit" class="min-h-14 rounded-[1.75rem]!" :disabled="form.processing">Sign in</MdButton>
        <MdButton variant="text" @click="toggle">
            {{ recovery ? 'Use the authenticator app' : 'Use a recovery code' }}
        </MdButton>
    </form>
</template>
