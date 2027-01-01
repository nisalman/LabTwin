<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import BrandMark from '@/components/BrandMark.vue';
import UiSnackbar from '@/components/UiSnackbar.vue';
import { imprint } from '@/routes';
import { index as instruments } from '@/routes/instruments';
import logo from '../../images/fraunhofer-ikts.png';
</script>

<template>
    <div class="flex min-h-dvh flex-col items-center justify-center gap-6 px-3 py-8">
        <main class="w-full max-w-[28rem] rounded-md border border-line bg-card p-5 shadow-bar sm:p-8">
            <Link href="/" class="mx-auto mb-5 block w-fit rounded-md" aria-label="LabTwin home"><BrandMark /></Link>
            <slot />
            <p class="mt-6 border-t border-line pt-5 text-center text-body-lg text-muted">
                You can
                <Link :href="instruments.url()" class="text-brand underline underline-offset-2">find an instrument</Link>
                without an account.
            </p>
        </main>
        <footer class="flex items-center gap-5 text-body text-muted">
            <img :src="logo" alt="Fraunhofer IKTS" class="h-9 rounded-md bg-white p-1.5" />
            <Link :href="imprint.url()" class="underline-offset-2 hover:underline">Imprint</Link>
        </footer>
    </div>
    <UiSnackbar />
</template>
