<script setup lang="ts">
/** A small area chart without axes: the shape of a number over time. */
import { computed, ref } from 'vue';
import type { Point } from '@/types';

const props = defineProps<{ points: Point[]; title: string }>();

const at = ref<number | null>(null);
const max = computed(() => Math.max(1, ...props.points.map(({ value }) => value)));
const x = (index: number) => (index / Math.max(1, props.points.length - 1)) * 100;
const y = (value: number) => 100 - (value / max.value) * 92;
const line = computed(() => props.points.map(({ value }, index) => `${index ? 'L' : 'M'}${x(index)},${y(value)}`).join(''));

function track(event: PointerEvent) {
    const box = (event.currentTarget as HTMLElement).getBoundingClientRect();
    const share = (event.clientX - box.left) / box.width;
    at.value = Math.min(props.points.length - 1, Math.max(0, Math.round(share * (props.points.length - 1))));
}
</script>

<template>
    <figure>
        <div class="relative h-20 touch-pan-y text-accent" aria-hidden="true" @pointermove="track" @pointerleave="at = null">
            <svg viewBox="0 0 100 100" preserveAspectRatio="none" class="size-full overflow-visible">
                <path :d="`${line}L100,100L0,100Z`" fill="currentColor" opacity="0.12" />
                <path :d="line" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round" vector-effect="non-scaling-stroke" />
            </svg>
            <template v-if="at !== null">
                <span class="absolute inset-y-0 w-px bg-muted/40" :style="{ left: `${x(at)}%` }" />
                <span
                    class="absolute size-2.5 -translate-1/2 rounded-full bg-accent ring-2 ring-card"
                    :style="{ left: `${x(at)}%`, top: `${y(points[at].value)}%` }"
                />
                <span
                    class="pointer-events-none absolute bottom-full z-10 mb-1 rounded-md border border-line bg-card px-2.5 py-1.5 text-body-sm whitespace-nowrap text-muted shadow-float"
                    :class="x(at) > 50 ? '-translate-x-full' : ''"
                    :style="{ left: `${x(at)}%` }"
                >
                    <strong class="text-title text-ink">{{ points[at].value }}</strong> {{ points[at].label }}
                </span>
            </template>
        </div>
        <div class="mt-1 flex justify-between text-body-sm text-muted" aria-hidden="true">
            <span>{{ points[0]?.label }}</span><span>{{ points.at(-1)?.label }}</span>
        </div>
        <table class="sr-only">
            <caption>{{ title }}</caption>
            <tr v-for="point in points" :key="point.label"><th scope="row">{{ point.label }}</th><td>{{ point.value }}</td></tr>
        </table>
    </figure>
</template>
