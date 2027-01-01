<script setup lang="ts">
import { icons, type IconName } from '@/lib/icons';

withDefaults(defineProps<{ name: IconName; size?: string }>(), { size: '1.25rem' });
</script>

<template>
    <span
        aria-hidden="true"
        class="inline-block shrink-0 [&>svg]:block [&>svg]:size-full [&>svg]:fill-current"
        :style="{ width: size, height: size }"
        v-html="icons[name]"
    />
</template>
