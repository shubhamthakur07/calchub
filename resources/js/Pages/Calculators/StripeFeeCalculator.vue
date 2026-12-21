<script setup>
import { ref, computed } from 'vue';
import CalculatorLayout from '@/Components/CalculatorLayout.vue';
import NumberInput from '@/Components/NumberInput.vue';
import DonutChart from '@/Components/DonutChart.vue';
import CopyResetBar from '@/Components/CopyResetBar.vue';
import { useLocale } from '@/composables/useLocale';
import { safeNum } from '@/utils/formatters';

const props = defineProps({
    calculator: Object,
    related: Array,
    seo: Object,
    region: String,
});

const { setCurrency, fmtCurrency, activeCurrency } = useLocale(props.region);

const countryPresets = {
    US: { label: 'United States', flag: '🇺🇸', currency: 'USD', pct: 2.9, fixed: 0.30, note: 'Standard domestic US card' },
    UK: { label: 'United Kingdom', flag: '🇬🇧', currency: 'GBP', pct: 1.5, fixed: 0.20, note: 'Standard UK domestic card' },
    AU: { label: 'Australia', flag: '🇦🇺', currency: 'AUD', pct: 1.7, fixed: 0.30, note: 'Domestic AU card' },
    EU: { label: 'European Union', flag: '🇪🇺', currency: 'EUR', pct: 1.5, fixed: 0.25, note: 'Standard EEA card' },
    IN: { label: 'India / International', flag: '🇮🇳', currency: 'INR', pct: 3.0, fixed: 0.00, note: 'International card (+GST may apply)' },
};

const selectedCountry = ref(props.region === 'UK' ? 'UK' : 'US');
const mode = ref('standard'); // 'standard' | 'reverse'
const amount = ref(1000);
const feePercent = ref(countryPresets[selectedCountry.value].pct);
const feeFixed = ref(countryPresets[selectedCountry.value].fixed);

const selectCountry = (code) => {
    selectedCountry.value = code;
    const p = countryPresets[code];
    feePercent.value = p.pct;
    feeFixed.value = p.fixed;
    setCurrency(p.currency);
};

const reset = () => {
    mode.value = 'standard';
    amount.value = 1000;
    selectCountry(props.region === 'UK' ? 'UK' : 'US');
};

const result = computed(() => {
    const amt = safeNum(amount.value, 0, 0);
    const p = safeNum(feePercent.value, 0, 0, 50) / 100;
    const f = safeNum(feeFixed.value, 0, 0, 100);

    if (mode.value === 'reverse') {
        const denom = Math.max(0.01, 1 - p);
        const charge = amt > 0 ? (amt + f) / denom : 0;
        const fee = Math.max(0, charge - amt);
        return {
            charge,
            fee,
            net: amt,
            effectivePct: charge > 0 ? (fee / charge) * 100 : 0,
        };
    }

    const fee = amt > 0 ? amt * p + f : 0;
    const net = Math.max(0, amt - fee);
    return {
        charge: amt,
        fee,
        net,
        effectivePct: amt > 0 ? (fee / amt) * 100 : 0,
    };
});

const chartSegments = computed(() => [
    {
        label: 'You Receive (Net)',
        value: result.value.net,
        formatted: fmtCurrency(result.value.net),
        color: '#10b981',
    },
    {
        label: 'Stripe Fee',
        value: result.value.fee,
        formatted: fmtCurrency(result.value.fee),
        color: '#f59e0b',
    },
]);

const copyText = computed(() =>
    [
        `Stripe Fee Breakdown (${countryPresets[selectedCountry.value].label})`,
        `Rate: ${feePercent.value}% + ${fmtCurrency(feeFixed.value)}`,
        `Amount to Charge: ${fmtCurrency(result.value.charge)}`,
        `Stripe Fee: ${fmtCurrency(result.value.fee)} (${result.value.effectivePct.toFixed(2)}%)`,
        `Net Payout Received: ${fmtCurrency(result.value.net)}`,
    ].join('\n')
);
</script>

<template>
    <CalculatorLayout :calculator="calculator" :related="related" :seo="seo" :region="region">
        <!-- Country Presets -->
        <div class="mb-5">
            <label class="block text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400 mb-2">
                Select Stripe Region Preset
            </label>
            <div class="flex flex-wrap gap-2">
                <button
                    v-for="(p, code) in countryPresets"
                    :key="code"
                    type="button"
                    @click="selectCountry(code)"
                    :class="[
                        'rounded-xl border px-3 py-2 text-xs sm:text-sm font-semibold transition cursor-pointer',
                        selectedCountry === code
                            ? 'border-brand-500 bg-brand-50 dark:bg-brand-900/40 text-brand-700 dark:text-brand-300'
                            : 'border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800',
                    ]"
                >
                    {{ p.flag }} {{ p.label }}
                </button>
            </div>
            <p class="mt-1.5 text-xs text-slate-500 dark:text-slate-400">
                Preset note: {{ countryPresets[selectedCountry].note }} ({{ countryPresets[selectedCountry].pct }}% + {{ activeCurrency.symbol }}{{ countryPresets[selectedCountry].fixed.toFixed(2) }}).
            </p>
        </div>

        <!-- Mode Toggle -->
        <div class="mb-6 inline-flex rounded-xl bg-slate-100 dark:bg-slate-800 p-1">
            <button
                type="button"
                @click="mode = 'standard'"
                :class="['rounded-lg px-4 py-1.5 text-sm font-semibold transition cursor-pointer', mode === 'standard' ? 'bg-white dark:bg-slate-900 shadow-xs text-slate-900 dark:text-white' : 'text-slate-500']"
            >
                Standard (Find Net Payout)
            </button>
            <button
                type="button"
                @click="mode = 'reverse'"
                :class="['rounded-lg px-4 py-1.5 text-sm font-semibold transition cursor-pointer', mode === 'reverse' ? 'bg-white dark:bg-slate-900 shadow-xs text-slate-900 dark:text-white' : 'text-slate-500']"
            >
                Reverse (Invoice Amount Needed)
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="space-y-5">
                <NumberInput
                    v-model="amount"
                    :label="mode === 'reverse' ? 'Exact Amount You Want to Receive' : 'Invoice / Charge Amount'"
                    :prefix="activeCurrency.symbol"
                    :min="0"
                    :max="10000000"
                    :slider-max="5000"
                    :step="10"
                    show-slider
                />

                <div class="grid grid-cols-2 gap-4">
                    <NumberInput
                        v-model="feePercent"
                        label="Percentage Fee"
                        suffix="%"
                        :min="0"
                        :max="15"
                        :step="0.05"
                    />
                    <NumberInput
                        v-model="feeFixed"
                        label="Fixed Fee"
                        :prefix="activeCurrency.symbol"
                        :min="0"
                        :max="20"
                        :step="0.05"
                    />
                </div>

                <CopyResetBar :copy-text="copyText" @reset="reset" />
            </div>

            <div class="space-y-6">
                <div class="rounded-2xl bg-slate-50 dark:bg-slate-950/60 border border-slate-200 dark:border-slate-800 p-5">
                    <div class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                        {{ mode === 'reverse' ? 'Amount to Invoice Client' : 'Net Payout You Receive' }}
                    </div>
                    <div class="mt-1 text-3xl sm:text-4xl font-extrabold text-brand-600 dark:text-brand-400 tabular-nums">
                        {{ fmtCurrency(mode === 'reverse' ? result.charge : result.net) }}
                    </div>

                    <div class="mt-4 grid grid-cols-2 gap-4 pt-4 border-t border-slate-200 dark:border-slate-800">
                        <div>
                            <div class="text-xs text-slate-500 dark:text-slate-400">Stripe Fee</div>
                            <div class="text-lg font-bold text-amber-600 dark:text-amber-400 tabular-nums">
                                {{ fmtCurrency(result.fee) }}
                            </div>
                            <div class="text-[11px] text-slate-400">{{ result.effectivePct.toFixed(2) }}% effective</div>
                        </div>
                        <div>
                            <div class="text-xs text-slate-500 dark:text-slate-400">
                                {{ mode === 'reverse' ? 'Net You Receive' : 'Gross Charged' }}
                            </div>
                            <div class="text-lg font-bold text-slate-900 dark:text-white tabular-nums">
                                {{ fmtCurrency(mode === 'reverse' ? result.net : result.charge) }}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200 dark:border-slate-800 p-5">
                    <DonutChart
                        :segments="chartSegments"
                        center-label="Gross Charge"
                        :center-value="fmtCurrency(result.charge)"
                    />
                </div>
            </div>
        </div>
    </CalculatorLayout>
</template>
