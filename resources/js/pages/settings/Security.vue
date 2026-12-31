<script setup lang="ts">
import { router, useForm } from '@inertiajs/vue3';
import { ref } from 'vue';
import MdButton from '@/components/MdButton.vue';
import MdTextField from '@/components/MdTextField.vue';
import PageHeader from '@/components/PageHeader.vue';
import { useToast } from '@/composables/useToast';
import { confirm, disable, enable } from '@/routes/two-factor';
import { update } from '@/routes/user-password';

defineProps<{
    twoFactor: boolean;
    setup: { qr: string; key: string } | null;
    recoveryCodes?: string[];
}>();

const { show } = useToast();

const passwordForm = useForm({ current_password: '', password: '', password_confirmation: '' });

const changePassword = () =>
    passwordForm.submit(update(), {
        preserveScroll: true,
        onSuccess: () => {
            passwordForm.reset();
            show({ kind: 'success', message: 'Password changed.' });
        },
        onError: () => passwordForm.reset('password', 'password_confirmation'),
    });

const codeForm = useForm({ code: '' });
const processing = ref(false);
const track = { preserveScroll: true, onStart: () => (processing.value = true), onFinish: () => (processing.value = false) };

const showRecoveryCodes = () => router.reload({ only: ['recoveryCodes'] });

const confirmSetup = () =>
    codeForm.submit(confirm(), {
        preserveScroll: true,
        errorBag: 'confirmTwoFactorAuthentication',
        onSuccess: () => {
            codeForm.reset();
            show({ kind: 'success', message: 'Two-step sign-in is on.' });
            showRecoveryCodes();
        },
    });

const turnOff = () => router.delete(disable.url(), track);
</script>

<template>
    <PageHeader title="Security" />

    <div class="grid max-w-md gap-12">
        <form class="grid gap-4" novalidate @submit.prevent="changePassword">
            <h2 class="text-title-lg">Password</h2>
            <MdTextField
                v-model="passwordForm.current_password"
                label="Current password"
                type="password"
                autocomplete="current-password"
                :error="passwordForm.errors.current_password"
            />
            <MdTextField
                v-model="passwordForm.password"
                label="New password"
                type="password"
                autocomplete="new-password"
                hint="At least 8 characters"
                :error="passwordForm.errors.password"
            />
            <MdTextField
                v-model="passwordForm.password_confirmation"
                label="Repeat new password"
                type="password"
                autocomplete="new-password"
            />
            <MdButton type="submit" class="justify-self-start" :disabled="passwordForm.processing">Change password</MdButton>
        </form>

        <section class="grid justify-items-start gap-4">
            <h2 class="text-title-lg">Two-step sign-in</h2>

            <template v-if="setup">
                <p>Scan this with an authenticator app, then enter the 6-digit code it shows.</p>
                <div class="rounded-md bg-white p-3" role="img" aria-label="QR code for the authenticator app" v-html="setup.qr" />
                <p class="text-body text-on-surface-variant">
                    No camera? Enter this key instead:
                    <code class="block text-title wrap-anywhere text-on-surface select-all">{{ setup.key }}</code>
                </p>
                <form class="grid w-full gap-4" novalidate @submit.prevent="confirmSetup">
                    <MdTextField
                        v-model="codeForm.code"
                        label="6-digit code"
                        inputmode="numeric"
                        autocomplete="one-time-code"
                        :error="codeForm.errors.code"
                    />
                    <div class="flex gap-2">
                        <MdButton type="submit" :disabled="codeForm.processing">Turn on</MdButton>
                        <MdButton variant="text" :disabled="processing" @click="turnOff">Cancel</MdButton>
                    </div>
                </form>
            </template>

            <template v-else-if="twoFactor">
                <p>On. Signing in asks for a code from your authenticator app.</p>
                <template v-if="recoveryCodes">
                    <p class="text-body text-on-surface-variant">
                        Keep these recovery codes somewhere safe. Each one signs you in once if you lose your phone.
                    </p>
                    <ul class="grid w-full gap-1 rounded-md bg-surface-container p-4 text-body-lg tabular-nums select-all">
                        <li v-for="code in recoveryCodes" :key="code">{{ code }}</li>
                    </ul>
                </template>
                <div class="flex flex-wrap gap-2">
                    <MdButton v-if="!recoveryCodes" variant="tonal" @click="showRecoveryCodes">Show recovery codes</MdButton>
                    <MdButton variant="danger-text" :disabled="processing" @click="turnOff">Turn off</MdButton>
                </div>
            </template>

            <template v-else>
                <p>Off. Turn it on to ask for a code from your phone in addition to the password.</p>
                <MdButton variant="tonal" :disabled="processing" @click="router.post(enable.url(), {}, track)">Set up</MdButton>
            </template>
        </section>
    </div>
</template>
