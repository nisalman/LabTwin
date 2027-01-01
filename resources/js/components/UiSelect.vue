<script setup lang="ts">
import { useId } from 'vue';
import type { NamedItem } from '@/types';
import UiField from './UiField.vue';
import UiIcon from './UiIcon.vue';

defineProps<{ label: string; options: NamedItem[]; error?: string; placeholder?: string; disabled?: boolean }>();

const model = defineModel<number | ''>({ required: true });
const id = useId();
</script>

<template>
    <UiField v-slot="{ controlClass, describedBy }" :id :label :error :class="disabled && 'opacity-50'">
        <select
            :id="id"
            v-model="model"
            :disabled="disabled"
            :class="[controlClass, 'appearance-none truncate pr-9']"
            :aria-invalid="Boolean(error)"
            :aria-describedby="describedBy"
        >
            <option v-if="placeholder" value="" disabled>{{ placeholder }}</option>
            <option
                v-for="option in options"
                :key="option.id"
                :value="option.id"
                class="bg-card text-ink"
            >
                {{ option.name }}
            </option>
        </select>
        <UiIcon name="dropDown" size="1rem" class="pointer-events-none absolute top-3 right-3 text-muted" />
    </UiField>
</template>
