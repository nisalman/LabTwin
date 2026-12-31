<script setup lang="ts">
import { useId } from 'vue';
import type { NamedItem } from '@/types';
import MdField from './MdField.vue';
import MdIcon from './MdIcon.vue';

defineProps<{ label: string; options: NamedItem[]; error?: string; placeholder?: string; disabled?: boolean }>();

const model = defineModel<number | ''>({ required: true });
const id = useId();
</script>

<template>
    <MdField v-slot="{ controlClass, describedBy }" :id :label :error :class="disabled && 'opacity-50'">
        <select
            :id="id"
            v-model="model"
            :disabled="disabled"
            :class="[controlClass, 'appearance-none truncate pr-12']"
            :aria-invalid="Boolean(error)"
            :aria-describedby="describedBy"
        >
            <option v-if="placeholder" value="" disabled>{{ placeholder }}</option>
            <option
                v-for="option in options"
                :key="option.id"
                :value="option.id"
                class="bg-surface-container text-on-surface"
            >
                {{ option.name }}
            </option>
        </select>
        <MdIcon name="dropDown" class="pointer-events-none absolute top-4 right-4 text-on-surface-variant" />
    </MdField>
</template>
