<script setup lang="ts">
import { Link } from '@inertiajs/vue3';
import BrandMark from '@/components/BrandMark.vue';
import MdSnackbar from '@/components/MdSnackbar.vue';
import { imprint } from '@/routes';
import { index as instruments } from '@/routes/instruments';
import logo from '../../images/fraunhofer-ikts.png';
</script>

<template>
    <div class="grid min-h-dvh gap-3 p-3 max-md:grid-rows-[auto_1fr] md:grid-cols-2">
        <div class="sign rounded-xl [--edge:1rem]">
            <div class="flex h-full flex-col justify-between gap-8 p-6 md:p-10">
                <Link href="/" class="self-start rounded-sm" aria-label="LabTwin home"><BrandMark on-sign /></Link>
                <div class="max-md:hidden">
                    <p class="max-w-[14ch] text-display text-balance">Every instrument has a place</p>
                    <p class="mt-4 max-w-[36ch] text-body-lg text-on-sign-variant">
                        Scan a label to see which building, room and shelf it belongs to, and record when you move it.
                    </p>
                </div>
                <div class="flex flex-wrap items-center justify-between gap-4 max-md:hidden">
                    <img :src="logo" alt="Fraunhofer IKTS" class="h-12 rounded-sm bg-white p-2" />
                    <Link :href="imprint.url()" class="text-body underline underline-offset-2">Imprint</Link>
                </div>
            </div>
        </div>
        <main class="grid justify-items-center px-3 py-8 md:items-center">
            <div class="w-full max-w-sm">
                <slot />
                <p class="mt-10 text-body text-on-surface-variant">
                    You can
                    <Link :href="instruments.url()" class="text-primary underline underline-offset-2">find an instrument</Link>
                    without an account.
                </p>
            </div>
        </main>
    </div>
    <MdSnackbar />
</template>
