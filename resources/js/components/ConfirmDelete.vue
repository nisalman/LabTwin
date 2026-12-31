<script setup lang="ts">
import { router } from '@inertiajs/vue3';
import { ref } from 'vue';
import MdButton from './MdButton.vue';
import MdDialog from './MdDialog.vue';

/** Parent sets the target to open the dialog and to null to close it. */
export interface DeleteTarget {
    name: string;
    url: string;
    consequence?: string;
}

const target = defineModel<DeleteTarget | null>({ required: true });
const processing = ref(false);

function confirm() {
    router.delete(target.value!.url, {
        preserveScroll: true,
        onStart: () => (processing.value = true),
        onFinish: () => {
            processing.value = false;
            target.value = null;
        },
    });
}
</script>

<template>
    <MdDialog
        :open="target !== null"
        :title="`Delete ${target?.name}?`"
        @update:open="target = $event ? target : null"
    >
        <p class="text-body text-on-surface-variant">{{ target?.consequence ?? 'This cannot be undone.' }}</p>
        <div class="mt-6 flex justify-end gap-2">
            <MdButton variant="text" @click="target = null">Cancel</MdButton>
            <MdButton variant="danger" :disabled="processing" @click="confirm">Delete</MdButton>
        </div>
    </MdDialog>
</template>
