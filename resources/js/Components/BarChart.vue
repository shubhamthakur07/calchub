<script setup>
import { computed } from 'vue';

const props = defineProps({
    data: {
        type: Array,
        required: true, // [{ label, primary, secondary }]
    },
    primaryLabel: { type: String, default: 'Invested' },
    secondaryLabel: { type: String, default: 'Returns' },
    primaryColor: { type: String, default: '#1665e8' },
    secondaryColor: { type: String, default: '#10b981' },
    formatY: { type: Function, default: (v) => String(Math.round(v)) },
});

const maxTotal = computed(() => {
    const m = Math.max(...props.data.map((d) => (d.primary || 0) + (d.secondary || 0)), 1);
    return m * 1.05;
});

const bars = computed(() => {
    const count = props.data.length;
    if (count === 0) return [];
    const width = 560;
    const height = 180;
    const gap = Math.max(2, Math.min(8, width / count * 0.25));
    const barW = Math.max(4, (width - gap * (count - 1)) / count);

    return props.data.map((d, idx) => {
        const pH = ((d.primary || 0) / maxTotal.value) * height;
        const sH = ((d.secondary || 0) / maxTotal.value) * height;
        return {
            ...d,
            x: idx * (barW + gap),
            width: barW,
            pY: height - pH,
            pH,
            sY: height - pH - sH,
            sH,
            showLabel: count <= 12 || idx === 0 || idx === count - 1 || idx % Math.ceil(count / 8) === 0,
        };
    });
});
</script>

<template>
    <div class="space-y-3">
        <div class="flex flex-wrap items-center justify-end gap-4 text-xs font-medium text-slate-600 dark:text-slate-300">
            <span class="flex items-center gap-1.5">
                <span class="h-2.5 w-2.5 rounded-sm" :style="{ backgroundColor: primaryColor }" />
                {{ primaryLabel }}
            </span>
            <span class="flex items-center gap-1.5">
                <span class="h-2.5 w-2.5 rounded-sm" :style="{ backgroundColor: secondaryColor }" />
                {{ secondaryLabel }}
            </span>
        </div>

        <div class="w-full overflow-x-auto">
            <svg viewBox="0 0 600 210" class="w-full h-auto min-w-[320px]" role="img" aria-label="Growth breakdown bar chart">
                <g transform="translate(20, 6)">
                    <line x1="0" y1="0" x2="560" y2="0" class="stroke-slate-200 dark:stroke-slate-800" stroke-dasharray="3 3" />
                    <line x1="0" y1="90" x2="560" y2="90" class="stroke-slate-200 dark:stroke-slate-800" stroke-dasharray="3 3" />
                    <line x1="0" y1="180" x2="560" y2="180" class="stroke-slate-300 dark:stroke-slate-700" />

                    <g v-for="(bar, idx) in bars" :key="idx">
                        <rect
                            :x="bar.x"
                            :y="bar.pY"
                            :width="bar.width"
                            :height="Math.max(0, bar.pH)"
                            :fill="primaryColor"
                            rx="2"
                        >
                            <title>{{ bar.label }} — {{ primaryLabel }}: {{ formatY(bar.primary) }}</title>
                        </rect>
                        <rect
                            v-if="bar.sH > 0"
                            :x="bar.x"
                            :y="bar.sY"
                            :width="bar.width"
                            :height="Math.max(0, bar.sH)"
                            :fill="secondaryColor"
                            rx="2"
                        >
                            <title>{{ bar.label }} — {{ secondaryLabel }}: {{ formatY(bar.secondary) }}</title>
                        </rect>
                        <text
                            v-if="bar.showLabel"
                            :x="bar.x + bar.width / 2"
                            y="198"
                            text-anchor="middle"
                            class="fill-slate-500 dark:fill-slate-400 text-[10px]"
                        >
                            {{ bar.label }}
                        </text>
                    </g>
                </g>
            </svg>
        </div>
    </div>
</template>
