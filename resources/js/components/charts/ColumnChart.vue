<script setup lang="ts">
/** One column per month, with a whole-number axis. */
import { computed, ref } from 'vue';
import type { Point } from '@/types';

const props = defineProps<{ points: Point[]; title: string }>();

const at = ref<number | null>(null);

/** Steps of 1, 2, 5, 10, 20, 50 and so on, at most five of them. */
const ticks = computed(() => {
    const max = Math.max(1, ...props.points.map(({ value }) => value));
    const power = 10 ** Math.floor(Math.log10(Math.max(1, max / 5)));
    const step = [1, 2, 5, 10].map((factor) => factor * power).find((size) => size * 5 >= max)!;

    return Array.from({ length: Math.ceil(max / step) + 1 }, (_, index) => index * step);
});
const height = (value: number) => `${(value / ticks.value.at(-1)!) * 100}%`;
</script>

<template>
    <figure class="flex min-h-56 flex-1 flex-col">
        <div class="relative ml-7 flex-1" aria-hidden="true">
            <span
                v-for="tick in ticks"
                :key="tick"
                class="absolute inset-x-0 border-t"
                :class="tick ? 'border-line' : 'border-field'"
                :style="{ bottom: height(tick) }"
            >
                <span class="absolute -top-2 -left-7 w-5 text-right text-body-sm text-muted tabular-nums">{{ tick }}</span>
            </span>
            <div class="absolute inset-0 flex" @pointerleave="at = null">
                <div
                    v-for="(point, index) in points"
                    :key="point.label"
                    class="relative flex flex-1 items-end justify-center"
                    @pointerenter="at = index"
                >
                    <span
                        class="w-3/5 max-w-5 rounded-t-sm bg-accent transition-opacity duration-150"
                        :class="at !== null && at !== index && 'opacity-50'"
                        :style="{ height: height(point.value) }"
                    />
                    <span
                        v-if="at === index"
                        class="pointer-events-none absolute z-10 mb-1 rounded-md border border-line bg-card px-2.5 py-1.5 text-body-sm whitespace-nowrap text-muted shadow-float"
                        :class="index < 2 ? 'left-0' : index > points.length - 3 ? 'right-0' : ''"
                        :style="{ bottom: height(point.value) }"
                    >
                        <strong class="text-title text-ink">{{ point.value }}</strong> {{ point.label }}
                    </span>
                </div>
            </div>
        </div>
        <div class="mt-2 ml-7 flex text-body-sm text-muted" aria-hidden="true">
            <span v-for="(point, index) in points" :key="point.label" class="flex-1 text-center" :class="index % 2 === 1 && 'max-sm:invisible'">
                {{ point.label.slice(0, 3) }}
            </span>
        </div>
        <table class="sr-only">
            <caption>{{ title }}</caption>
            <tr v-for="point in points" :key="point.label"><th scope="row">{{ point.label }}</th><td>{{ point.value }}</td></tr>
        </table>
    </figure>
</template>
