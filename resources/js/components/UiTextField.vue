<script setup lang="ts">
import { ref, useAttrs, useId } from 'vue';
import UiField from './UiField.vue';
import UiIconButton from './UiIconButton.vue';

defineOptions({ inheritAttrs: false });

const props = withDefaults(
    defineProps<{
        label: string;
        type?: string;
        error?: string;
        hint?: string;
        optional?: boolean;
        multiline?: boolean;
    }>(),
    { type: 'text', error: undefined, hint: undefined },
);

const model = defineModel<string>({ required: true });
const attrs = useAttrs();
const id = useId();
const revealed = ref(false);
const input = ref<HTMLInputElement | HTMLTextAreaElement>();

defineExpose({ focus: () => input.value?.focus() });
</script>

<template>
    <UiField v-slot="{ controlClass, describedBy }" :id :label :error :hint :optional>
        <textarea
            v-if="multiline"
            :id="id"
            ref="input"
            v-model="model"
            rows="3"
            v-bind="attrs"
            :class="controlClass"
            :aria-invalid="Boolean(error)"
            :aria-describedby="describedBy"
        />
        <template v-else>
            <input
                :id="id"
                ref="input"
                v-model="model"
                v-bind="attrs"
                :type="revealed ? 'text' : props.type"
                :required="!optional"
                :class="[controlClass, type === 'password' && 'pr-11']"
                :aria-invalid="Boolean(error)"
                :aria-describedby="describedBy"
            />
            <UiIconButton
                v-if="type === 'password'"
                class="absolute top-1 right-1 pointer-coarse:-top-0.5"
                :icon="revealed ? 'visibilityOff' : 'visibility'"
                :label="revealed ? 'Hide password' : 'Show password'"
                @click="revealed = !revealed"
            />
        </template>
    </UiField>
</template>
