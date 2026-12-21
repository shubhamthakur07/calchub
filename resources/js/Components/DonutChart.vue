<script setup>
import { computed } from 'vue';

const props = defineProps({
    segments: {
        type: Array,
        required: true, // [{ label, value, formatted, color }]
    },
    centerLabel: { type: String, default: 'Total' },
    centerValue: { type: String, default: '' },
    size: { type: Number, default: 180 },
});

const radius = 64;
const circumference = 2 * Math.PI * radius;

const total = computed(() =>
    props.segments.reduce((sum, s) => sum + Math.max(0, Number(s.value) || 0), 0)
);

const arcs = computed(() => {
    let offset = 0;
    return props.segments.map((s) => {
        const val = Math.max(0, Number(s.value) || 0);
        const pct = total.value > 0 ? val / total.value : 0;
        const dash = pct * circumference;
        const item = {
            ...s,
            pct: pct * 100,
            dasharray: `${dash} ${circumference - dash}`,
            dashoffset: -offset,
        };
        offset += dash;
        return item;
    });
});
</script>

<template>
    <div class="flex flex-col sm:flex-row items-center gap-6">
        <div class="relative shrink-0" :style="{ width: `${size}px`, height: `${size}px` }">
            <svg viewBox="0 0 160 160" class="w-full h-full -rotate-90" role="img" :aria-label="centerLabel">
                <circle
                    cx="80"
                    cy="80"
                    :r="radius"
                    fill="none"
                    class="stroke-slate-200 dark:stroke-slate-800"
                    stroke-width="20"
                />
                <circle
                    v-for="(arc, idx) in arcs"
                    :key="idx"
                    cx="80"
                    cy="80"
                    :r="radius"
                    fill="none"
                    :stroke="arc.color"
                    stroke-width="20"
                    :stroke-dasharray="arc.dasharray"
                    :stroke-dashoffset="arc.dashoffset"
                    stroke-linecap="butt"
                    class="transition-all duration-300 ease-out"
                />
            </svg>
            <div class="absolute inset-0 flex flex-col items-center justify-center text-center px-3">
                <span class="text-[11px] font-medium uppercase tracking-wide text-slate-500 dark:text-slate-400">
                    {{ centerLabel }}
                </span>
                <span class="mt-0.5 text-sm sm:text-base font-bold text-slate-900 dark:text-white tabular-nums leading-tight">
                    {{ centerValue }}
                </span>
            </div>
        </div>

        <ul class="w-full space-y-2.5 text-sm">
            <li v-for="(arc, idx) in arcs" :key="idx" class="flex items-center justify-between gap-3">
                <div class="flex items-center gap-2 min-w-0">
                    <span
                        class="h-3 w-3 shrink-0 rounded-full"
                        :style="{ backgroundColor: arc.color }"
                    />
                    <span class="truncate text-slate-600 dark:text-slate-300">{{ arc.label }}</span>
                </div>
                <div class="flex items-baseline gap-2 shrink-0 tabular-nums">
                    <span class="font-semibold text-slate-900 dark:text-white">{{ arc.formatted }}</span>
                    <span class="text-xs text-slate-400 dark:text-slate-500 w-10 text-right">
                        {{ arc.pct.toFixed(0) }}%
                    </span>
                </div>
            </li>
        </ul>
    </div>
</template>
