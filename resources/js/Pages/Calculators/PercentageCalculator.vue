<script setup>
import { ref, computed } from 'vue';
import CalculatorLayout from '@/Components/CalculatorLayout.vue';
import CopyResetBar from '@/Components/CopyResetBar.vue';
import { safeNum } from '@/utils/formatters';

const props = defineProps({
    calculator: Object,
    related: Array,
    seo: Object,
    region: String,
});

// 1: What is X% of Y?
const aX = ref(15);
const aY = ref(240);
const resultA = computed(() => {
    const x = safeNum(aX.value, 0);
    const y = safeNum(aY.value, 0);
    return (x / 100) * y;
});

// 2: X is what % of Y?
const bX = ref(750);
const bY = ref(3000);
const resultB = computed(() => {
    const x = safeNum(bX.value, 0);
    const y = safeNum(bY.value, 0);
    if (y === 0) return 0;
    return (x / y) * 100;
});

// 3: % increase / decrease from X to Y
const cFrom = ref(60000);
const cTo = ref(67500);
const resultC = computed(() => {
    const f = safeNum(cFrom.value, 0);
    const t = safeNum(cTo.value, 0);
    if (f === 0) return { pct: 0, diff: t - f };
    return { pct: ((t - f) / Math.abs(f)) * 100, diff: t - f };
});

const reset = () => {
    aX.value = 15; aY.value = 240;
    bX.value = 750; bY.value = 3000;
    cFrom.value = 60000; cTo.value = 67500;
};

const fmt = (n) => {
    if (!Number.isFinite(n)) return '0';
    return Number(n.toFixed(4)).toLocaleString('en-US', { maximumFractionDigits: 4 });
};

const copyText = computed(() =>
    [
        `1) ${aX.value}% of ${aY.value} = ${fmt(resultA.value)}`,
        `2) ${bX.value} is ${fmt(resultB.value)}% of ${bY.value}`,
        `3) From ${cFrom.value} to ${cTo.value} = ${resultC.value.pct >= 0 ? '+' : ''}${fmt(resultC.value.pct)}% (diff: ${fmt(resultC.value.diff)})`,
    ].join('\n')
);
</script>

<template>
    <CalculatorLayout :calculator="calculator" :related="related" :seo="seo" :region="region">
        <div class="space-y-5">
            <!-- Card 1: What is X% of Y? -->
            <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-slate-50/70 dark:bg-slate-950/50 p-5">
                <div class="text-xs font-bold uppercase tracking-wide text-brand-600 dark:text-brand-400 mb-3">
                    1. What is X% of Y?
                </div>
                <div class="flex flex-wrap items-center gap-3 text-sm sm:text-base font-medium">
                    <span>What is</span>
                    <input
                        v-model.number="aX"
                        type="number"
                        step="any"
                        aria-label="Percentage X"
                        class="w-24 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3 py-2 font-bold tabular-nums focus:border-brand-500 focus:outline-none"
                    />
                    <span>% of</span>
                    <input
                        v-model.number="aY"
                        type="number"
                        step="any"
                        aria-label="Value Y"
                        class="w-32 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3 py-2 font-bold tabular-nums focus:border-brand-500 focus:outline-none"
                    />
                    <span>=</span>
                    <span class="rounded-xl bg-brand-600 text-white px-4 py-2 font-extrabold tabular-nums">
                        {{ fmt(resultA) }}
                    </span>
                </div>
            </div>

            <!-- Card 2: X is what % of Y? -->
            <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-slate-50/70 dark:bg-slate-950/50 p-5">
                <div class="text-xs font-bold uppercase tracking-wide text-emerald-600 dark:text-emerald-400 mb-3">
                    2. X is what percent of Y?
                </div>
                <div class="flex flex-wrap items-center gap-3 text-sm sm:text-base font-medium">
                    <input
                        v-model.number="bX"
                        type="number"
                        step="any"
                        aria-label="Part value X"
                        class="w-28 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3 py-2 font-bold tabular-nums focus:border-brand-500 focus:outline-none"
                    />
                    <span>is what % of</span>
                    <input
                        v-model.number="bY"
                        type="number"
                        step="any"
                        aria-label="Whole value Y"
                        class="w-32 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3 py-2 font-bold tabular-nums focus:border-brand-500 focus:outline-none"
                    />
                    <span>=</span>
                    <span class="rounded-xl bg-emerald-600 text-white px-4 py-2 font-extrabold tabular-nums">
                        {{ fmt(resultB) }}%
                    </span>
                </div>
            </div>

            <!-- Card 3: % Increase / Decrease -->
            <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-slate-50/70 dark:bg-slate-950/50 p-5">
                <div class="text-xs font-bold uppercase tracking-wide text-violet-600 dark:text-violet-400 mb-3">
                    3. Percentage Increase / Decrease
                </div>
                <div class="flex flex-wrap items-center gap-3 text-sm sm:text-base font-medium">
                    <span>From</span>
                    <input
                        v-model.number="cFrom"
                        type="number"
                        step="any"
                        aria-label="Initial value"
                        class="w-32 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3 py-2 font-bold tabular-nums focus:border-brand-500 focus:outline-none"
                    />
                    <span>to</span>
                    <input
                        v-model.number="cTo"
                        type="number"
                        step="any"
                        aria-label="New value"
                        class="w-32 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3 py-2 font-bold tabular-nums focus:border-brand-500 focus:outline-none"
                    />
                    <span>=</span>
                    <span
                        :class="[
                            'rounded-xl px-4 py-2 font-extrabold tabular-nums text-white',
                            resultC.pct >= 0 ? 'bg-emerald-600' : 'bg-rose-600',
                        ]"
                    >
                        {{ resultC.pct >= 0 ? '+' : '' }}{{ fmt(resultC.pct) }}%
                    </span>
                </div>
                <p class="mt-2.5 text-xs text-slate-500 dark:text-slate-400 tabular-nums">
                    Absolute difference: <strong>{{ resultC.diff >= 0 ? '+' : '' }}{{ fmt(resultC.diff) }}</strong>
                    ({{ resultC.pct >= 0 ? 'Increase' : 'Decrease' }})
                </p>
            </div>

            <CopyResetBar :copy-text="copyText" copy-label="Copy All Results" @reset="reset" />
        </div>
    </CalculatorLayout>
</template>
