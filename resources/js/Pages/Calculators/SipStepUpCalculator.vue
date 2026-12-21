<script setup>
import { ref, computed } from 'vue';
import CalculatorLayout from '@/Components/CalculatorLayout.vue';
import NumberInput from '@/Components/NumberInput.vue';
import DonutChart from '@/Components/DonutChart.vue';
import BarChart from '@/Components/BarChart.vue';
import CopyResetBar from '@/Components/CopyResetBar.vue';
import { useLocale } from '@/composables/useLocale';
import { safeNum } from '@/utils/formatters';

const props = defineProps({
    calculator: Object,
    related: Array,
    seo: Object,
    region: String,
});

const { activeCurrency, fmtCurrency, fmtCurrencyCompact } = useLocale(props.region);

const monthlyInvestment = ref(500);
const annualStepUp = ref(10);
const expectedReturn = ref(8);
const years = ref(15);

const reset = () => {
    monthlyInvestment.value = 500;
    annualStepUp.value = 10;
    expectedReturn.value = 8;
    years.value = 15;
};

const projection = computed(() => {
    const startPmt = safeNum(monthlyInvestment.value, 0, 0);
    const step = safeNum(annualStepUp.value, 0, 0, 50) / 100;
    const rMonthly = safeNum(expectedReturn.value, 0, 0, 40) / 100 / 12;
    const totalYears = Math.max(1, Math.min(50, Math.round(safeNum(years.value, 15, 1, 50))));

    const rows = [];
    let balance = 0;
    let invested = 0;
    let flatBalance = 0;

    for (let y = 1; y <= totalYears; y++) {
        const pmt = startPmt * Math.pow(1 + step, y - 1);
        for (let m = 1; m <= 12; m++) {
            balance = (balance + pmt) * (1 + rMonthly);
            invested += pmt;
            flatBalance = (flatBalance + startPmt) * (1 + rMonthly);
        }
        rows.push({
            year: y,
            monthlyPmt: pmt,
            invested,
            returns: Math.max(0, balance - invested),
            total: balance,
            flatTotal: flatBalance,
        });
    }
    return rows;
});

const summary = computed(() => projection.value[projection.value.length - 1] || { invested: 0, returns: 0, total: 0, flatTotal: 0 });
const stepUpGain = computed(() => Math.max(0, summary.value.total - summary.value.flatTotal));

const chartSegments = computed(() => [
    {
        label: 'Invested Amount',
        value: summary.value.invested,
        formatted: fmtCurrency(summary.value.invested, 0),
        color: '#1665e8',
    },
    {
        label: 'Estimated Returns',
        value: summary.value.returns,
        formatted: fmtCurrency(summary.value.returns, 0),
        color: '#10b981',
    },
]);

const barData = computed(() =>
    projection.value.map((r) => ({
        label: `Y${r.year}`,
        primary: r.invested,
        secondary: r.returns,
    }))
);

const copyText = computed(() =>
    [
        'Step-Up SIP / Investment Projection',
        `Starting Monthly Investment: ${fmtCurrency(monthlyInvestment.value, 0)}`,
        `Annual Step-Up: ${annualStepUp.value}%`,
        `Expected Annual Return: ${expectedReturn.value}%`,
        `Time Period: ${years.value} years`,
        `Total Invested: ${fmtCurrency(summary.value.invested, 0)}`,
        `Estimated Returns: ${fmtCurrency(summary.value.returns, 0)}`,
        `Total Value: ${fmtCurrency(summary.value.total, 0)}`,
    ].join('\n')
);
</script>

<template>
    <CalculatorLayout :calculator="calculator" :related="related" :seo="seo" :region="region">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="space-y-5">
                <NumberInput
                    v-model="monthlyInvestment"
                    label="Starting Monthly Investment"
                    :prefix="activeCurrency.symbol"
                    :min="10"
                    :max="500000"
                    :slider-max="5000"
                    :step="25"
                    show-slider
                />

                <NumberInput
                    v-model="annualStepUp"
                    label="Annual Step-Up Increase"
                    suffix="%"
                    :min="0"
                    :max="30"
                    :step="1"
                    show-slider
                />

                <NumberInput
                    v-model="expectedReturn"
                    label="Expected Annual Return"
                    suffix="%"
                    :min="0"
                    :max="30"
                    :step="0.5"
                    show-slider
                />

                <NumberInput
                    v-model="years"
                    label="Investment Period"
                    suffix="yrs"
                    :min="1"
                    :max="40"
                    :step="1"
                    show-slider
                />

                <CopyResetBar :copy-text="copyText" @reset="reset" />
            </div>

            <div class="space-y-6">
                <div class="rounded-2xl bg-slate-50 dark:bg-slate-950/60 border border-slate-200 dark:border-slate-800 p-5">
                    <div class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                        Projected Total Value
                    </div>
                    <div class="mt-1 text-3xl sm:text-4xl font-extrabold text-brand-600 dark:text-brand-400 tabular-nums">
                        {{ fmtCurrency(summary.total, 0) }}
                    </div>
                    <p v-if="annualStepUp > 0" class="mt-1 text-xs text-emerald-600 dark:text-emerald-400 font-medium tabular-nums">
                        +{{ fmtCurrency(stepUpGain, 0) }} extra compared to a flat monthly plan
                    </p>

                    <div class="mt-4 grid grid-cols-2 gap-4 pt-4 border-t border-slate-200 dark:border-slate-800">
                        <div>
                            <div class="text-xs text-slate-500 dark:text-slate-400">Invested Amount</div>
                            <div class="text-lg font-bold text-slate-900 dark:text-white tabular-nums">
                                {{ fmtCurrency(summary.invested, 0) }}
                            </div>
                        </div>
                        <div>
                            <div class="text-xs text-slate-500 dark:text-slate-400">Estimated Returns</div>
                            <div class="text-lg font-bold text-emerald-600 dark:text-emerald-400 tabular-nums">
                                {{ fmtCurrency(summary.returns, 0) }}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200 dark:border-slate-800 p-5">
                    <DonutChart
                        :segments="chartSegments"
                        center-label="Total Value"
                        :center-value="fmtCurrency(summary.total, 0)"
                    />
                </div>
            </div>
        </div>

        <div class="mt-8 pt-6 border-t border-slate-200 dark:border-slate-800">
            <h2 class="text-base font-bold text-slate-900 dark:text-white mb-3">
                Step-Up Wealth Growth Over Time
            </h2>
            <BarChart
                :data="barData"
                primary-label="Invested Amount"
                secondary-label="Estimated Returns"
                :format-y="fmtCurrencyCompact"
            />
        </div>
    </CalculatorLayout>
</template>
