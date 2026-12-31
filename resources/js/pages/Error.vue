<script setup lang="ts">
import { computed } from 'vue';
import MdButton from '@/components/MdButton.vue';
import PageHeader from '@/components/PageHeader.vue';

const props = defineProps<{ status: number }>();

const messages: Record<number, [title: string, text: string]> = {
    403: ['Admins only', 'Your account cannot open this page. Ask an admin if you need access.'],
    404: ['Nothing here', 'This address does not exist, or the instrument was deleted. Search for it above.'],
    429: ['Too many requests', 'Wait a minute, then try again.'],
    500: ['Something broke', 'The error was logged. Try again, and tell an admin if it keeps happening.'],
    503: ['Down for maintenance', 'LabTwin will be back shortly.'],
};

const message = computed(() => messages[props.status] ?? messages[500]);
</script>

<template>
    <section class="pane">
        <PageHeader :title="message[0]" />
        <p class="max-w-prose text-on-surface-variant">{{ message[1] }}</p>
        <MdButton class="mt-6" href="/">Go to the start page</MdButton>
    </section>
</template>
