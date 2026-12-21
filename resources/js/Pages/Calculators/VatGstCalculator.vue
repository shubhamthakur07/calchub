<script setup>
import { ref, computed } from 'vue';
import CalculatorLayout from '@/Components/CalculatorLayout.vue';
import NumberInput from '@/Components/NumberInput.vue';
import CopyResetBar from '@/Components/CopyResetBar.vue';
import { useLocale } from '@/composables/useLocale';
import { safeNum } from '@/utils/formatters';

const props = defineProps({
    calculator: Object,
    related: Array,
    seo: Object,
    region: String,
});

const { activeCurrency, fmtCurrency, setCurrency } = useLocale(props.region);

const mode = ref('add'); // 'add' | 'remove'
const amount = ref(1000);
const rate = ref(props.region === 'UK' ? 20 : 20);

const presets = [
    { label: 'UK VAT 20%', rate: 20, currency: 'GBP' },
    { label: 'UK VAT 5%', rate: 5, currency: 'GBP' },
    { label: 'Australia GST 10%', rate: 10, currency: 'AUD' },
    { label: 'India GST 5%', rate: 5, currency: 'INR' },
    { label: 'India GST 12%', rate: 12, currency: 'INR' },
    { label: 'India GST 18%', rate: 18, currency: 'INR' },
    { label: 'India GST 28%', rate: 28, currency: 'INR' },
];

const applyPreset = (p) => {
    rate.value = p.rate;
    setCurrency(p.currency);
};

const reset = () => {
    mode.value = 'add';
    amount.value = 1000;
    rate.value = 20;
};

const calc = computed(() => {
    const amt = safeNum(amount.value, 0, 0);
    const r = safeNum(rate.value, 0, 0, 100) / 100;

    if (mode.value === 'remove') {
        const net = r >= 0 ? amt / (1 + r) : amt;
        const tax = amt - net;
        return { net, tax, gross: amt };
    }

    const tax = amt * r;
    const gross = amt + tax;
    return { net: amt, tax, gross };
});

const copyText = computed(() =>
    [
        `VAT / GST Calculation (${mode.value === 'add' ? 'Add Tax' : 'Remove Tax'} @ ${rate.value}%)`,
        `Net Price (Excl. Tax): ${fmtCurrency(calc.value.net)}`,
        `Tax Amount (${rate.value}%): ${fmtCurrency(calc.value.tax)}`,
        `Gross Total (Incl. Tax): ${fmtCurrency(calc.value.gross)}`,
    ].join('\n')
);
</script>

<template>
    <CalculatorLayout :calculator="calculator" :related="related" :seo="seo" :region="region">
        <!-- Quick Presets -->
        <div class="mb-5">
            <label class="block text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400 mb-2">
                Region Tax Rate Presets
            </label>
            <div class="flex flex-wrap gap-2">
                <button
                    v-for="p in presets"
                    :key="p.label"
                    type="button"
                    @click="applyPreset(p)"
                    :class="[
                        'rounded-xl border px-3 py-1.5 text-xs font-semibold transition cursor-pointer',
                        Number(rate) === p.rate && activeCurrency.code === p.currency
                            ? 'border-brand-500 bg-brand-50 dark:bg-brand-900/40 text-brand-700 dark:text-brand-300'
                            : 'border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800',
                    ]"
                >
                    {{ p.label }}
                </button>
            </div>
        </div>

        <!-- Add / Remove Toggle -->
        <div class="mb-6 inline-flex rounded-xl bg-slate-100 dark:bg-slate-800 p-1">
            <button
                type="button"
                @click="mode = 'add'"
                :class="['rounded-lg px-4 py-1.5 text-sm font-semibold transition cursor-pointer', mode === 'add' ? 'bg-white dark:bg-slate-900 shadow-xs text-slate-900 dark:text-white' : 'text-slate-500']"
            >
                + Add VAT / GST
            </button>
            <button
                type="button"
                @click="mode = 'remove'"
                :class="['rounded-lg px-4 py-1.5 text-sm font-semibold transition cursor-pointer', mode === 'remove' ? 'bg-white dark:bg-slate-900 shadow-xs text-slate-900 dark:text-white' : 'text-slate-500']"
            >
                − Remove VAT / GST
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-start">
            <div class="space-y-5">
                <NumberInput
                    v-model="amount"
                    :label="mode === 'add' ? 'Net Amount (Excluding Tax)' : 'Gross Amount (Including Tax)'"
                    :prefix="activeCurrency.symbol"
                    :min="0"
                    :max="100000000"
                    :slider-max="10000"
                    :step="10"
                    show-slider
                />

                <NumberInput
                    v-model="rate"
                    label="Custom Tax Rate"
                    suffix="%"
                    :min="0"
                    :max="50"
                    :step="0.5"
                    show-slider
                />

                <CopyResetBar :copy-text="copyText" @reset="reset" />
            </div>

            <div class="rounded-2xl bg-slate-50 dark:bg-slate-950/60 border border-slate-200 dark:border-slate-800 p-6 space-y-4">
                <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-800 pb-3">
                    <span class="text-sm text-slate-600 dark:text-slate-300">Net Price (Excl. Tax)</span>
                    <span class="text-xl font-bold text-slate-900 dark:text-white tabular-nums">
                        {{ fmtCurrency(calc.net) }}
                    </span>
                </div>
                <div class="flex items-center justify-between border-b border-slate-200 dark:border-slate-800 pb-3">
                    <span class="text-sm text-slate-600 dark:text-slate-300">VAT / GST ({{ rate }}%)</span>
                    <span class="text-xl font-bold text-amber-600 dark:text-amber-400 tabular-nums">
                        {{ fmtCurrency(calc.tax) }}
                    </span>
                </div>
                <div class="flex items-center justify-between pt-1">
                    <span class="text-sm font-bold text-slate-900 dark:text-white">Gross Total (Incl. Tax)</span>
                    <span class="text-2xl sm:text-3xl font-extrabold text-brand-600 dark:text-brand-400 tabular-nums">
                        {{ fmtCurrency(calc.gross) }}
                    </span>
                </div>
            </div>
        </div>
    </CalculatorLayout>
</template>
