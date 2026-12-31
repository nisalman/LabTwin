<script setup lang="ts">
import MdIcon from '@/components/MdIcon.vue';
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
    <fieldset>
        <legend class="mb-3 text-title">Theme</legend>
        <div class="flex flex-wrap gap-1">
            <label
                v-for="option in options"
                :key="option.value"
                class="state-layer inline-flex min-h-12 cursor-pointer items-center gap-2 rounded-sm bg-surface-container-high px-4 sm:px-5 text-label transition-[border-radius] duration-200 first:rounded-l-[1.5rem] last:rounded-r-[1.5rem] has-checked:rounded-[1.5rem] has-checked:bg-primary has-checked:text-on-primary has-focus-visible:outline-3 has-focus-visible:outline-offset-2 has-focus-visible:outline-secondary"
            >
                <input
                    type="radio"
                    name="appearance"
                    class="sr-only"
                    :value="option.value"
                    :checked="appearance === option.value"
                    @change="setAppearance(option.value)"
                />
                <MdIcon :name="appearance === option.value ? 'check' : option.icon" size="1.25rem" />{{ option.label }}
            </label>
        </div>
    </fieldset>
    <p class="mt-4 text-body text-on-surface-variant">Device follows the setting of your computer or phone. Saved in this browser.</p>
</template>
