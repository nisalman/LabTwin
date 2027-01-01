<script setup lang="ts">
import PageHeader from '@/components/PageHeader.vue';

defineProps<{ html: string }>();
</script>

<template>
    <PageHeader title="Imprint" />

    <section class="card">
        <!-- Written by admins in the imprint editor -->
        <div v-if="html" class="prose" v-html="html" />
        <p v-else class="text-muted">No imprint has been published yet.</p>
    </section>
</template>
