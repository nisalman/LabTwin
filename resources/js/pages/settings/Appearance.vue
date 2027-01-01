<script setup lang="ts">
import UiIcon from '@/components/UiIcon.vue';
import PageHeader from '@/components/PageHeader.vue';
import { type Appearance, useAppearance } from '@/composables/useAppearance';
import type { IconName } from '@/lib/icons';

const { appearance, setAppearance } = useAppearance();

const options: { value: Appearance; label: string; icon: IconName }[] = [
    { value: 'light', label: 'Light', icon: 'lightMode' },
    { value: 'dark', label: 'Dark', icon: 'darkMode' },
    { value: 'system', label: 'Device', icon: 'systemMode' },
];
</script>

<template>
    <PageHeader title="Appearance" />

    <section class="card">
        <fieldset>
            <legend class="mb-3 text-title">Theme</legend>
            <div class="flex flex-wrap gap-2">
                <label
                    v-for="option in options"
                    :key="option.value"
                    class="inline-flex min-h-10 cursor-pointer items-center gap-2 rounded-md border border-line px-4 text-label transition-colors duration-150 hover:bg-subtle has-checked:border-solid has-checked:bg-solid has-checked:text-on-solid has-focus-visible:outline-2 has-focus-visible:outline-offset-2 has-focus-visible:outline-brand pointer-coarse:min-h-11"
                >
                    <input
                        type="radio"
                        name="appearance"
                        class="sr-only"
                        :value="option.value"
                        :checked="appearance === option.value"
                        @change="setAppearance(option.value)"
                    />
                    <UiIcon :name="option.icon" size="1.125rem" />{{ option.label }}
                </label>
            </div>
        </fieldset>
        <p class="mt-4 text-body text-muted">Device follows the setting of your computer or phone. Saved in this browser.</p>
    </section>
</template>
