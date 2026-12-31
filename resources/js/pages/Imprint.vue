<script setup lang="ts">
import PageHeader from '@/components/PageHeader.vue';

defineProps<{ html: string }>();
</script>

<template>
    <section class="pane">
        <PageHeader title="Imprint" />
        <!-- Written by admins in the imprint editor -->
        <div v-if="html" class="prose" v-html="html" />
        <p v-else class="text-on-surface-variant">No imprint has been published yet.</p>
    </section>
</template>
