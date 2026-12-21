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

const { activeCurrency, fmtCurrency } = useLocale(props.region);

const loanType = ref('auto');
const amount = ref(25000);
const apr = ref(7.2);
const tenureUnit = ref('years'); // 'years' | 'months'
const tenureValue = ref(5);

const setPreset = (type) => {
    loanType.value = type;
    if (type === 'personal') {
        amount.value = 15000;
        apr.value = 9.5;
        tenureUnit.value = 'years';
        tenureValue.value = 3;
    } else if (type === 'auto') {
        amount.value = 25000;
        apr.value = 7.2;
        tenureUnit.value = 'years';
        tenureValue.value = 5;
    } else {
        amount.value = 200000;
        apr.value = 6.25;
        tenureUnit.value = 'years';
        tenureValue.value = 20;
    }
};

const reset = () => setPreset('auto');

const switchUnit = (unit) => {
    if (unit === tenureUnit.value) return;
    const val = safeNum(tenureValue.value, 1, 1);
    if (unit === 'months') {
        tenureValue.value = Math.round(val * 12);
    } else {
        tenureValue.value = Math.max(1, Math.round(val / 12));
    }
    tenureUnit.value = unit;
};

const months = computed(() => {
    const raw = safeNum(tenureValue.value, 1, 1);
    return tenureUnit.value === 'years' ? Math.round(raw * 12) : Math.round(raw);
});

const monthlyPayment = computed(() => {
    const P = safeNum(amount.value, 0, 0);
    const n = Math.max(1, months.value);
    const annualR = safeNum(apr.value, 0, 0, 60);
    if (P <= 0) return 0;
    if (annualR === 0) return P / n;
    const r = annualR / 100 / 12;
    const f = Math.pow(1 + r, n);
    return (P * r * f) / (f - 1);
});

const totalPayment = computed(() => monthlyPayment.value * months.value);
const totalInterest = computed(() => Math.max(0, totalPayment.value - safeNum(amount.value, 0, 0)));

const chartSegments = computed(() => [
    {
        label: 'Principal Borrowed',
        value: safeNum(amount.value, 0, 0),
        formatted: fmtCurrency(amount.value, 0),
        color: '#1665e8',
    },
    {
        label: 'Total Interest',
        value: totalInterest.value,
        formatted: fmtCurrency(totalInterest.value, 0),
        color: '#ef4444',
    },
]);

const copyText = computed(() =>
    [
        `Loan Payment Summary (${loanType.value.toUpperCase()})`,
        `Loan Amount: ${fmtCurrency(amount.value)}`,
        `APR: ${apr.value}%`,
        `Term: ${months.value} months`,
        `Monthly Payment: ${fmtCurrency(monthlyPayment.value)}`,
        `Total Interest: ${fmtCurrency(totalInterest.value)}`,
        `Total Repayment: ${fmtCurrency(totalPayment.value)}`,
    ].join('\n')
);
</script>

<template>
    <CalculatorLayout :calculator="calculator" :related="related" :seo="seo" :region="region">
        <div class="mb-6 flex flex-wrap gap-2">
            <button
                v-for="t in [{ id: 'personal', label: 'Personal Loan' }, { id: 'auto', label: 'Auto / Car Loan' }, { id: 'home', label: 'Home Loan' }]"
                :key="t.id"
                type="button"
                @click="setPreset(t.id)"
                :class="[
                    'rounded-xl px-4 py-1.5 text-sm font-semibold border transition cursor-pointer',
                    loanType === t.id
                        ? 'border-brand-500 bg-brand-50 dark:bg-brand-900/40 text-brand-700 dark:text-brand-300'
                        : 'border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300',
                ]"
            >
                {{ t.label }}
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="space-y-5">
                <NumberInput
                    v-model="amount"
                    label="Loan Amount"
                    :prefix="activeCurrency.symbol"
                    :min="100"
                    :max="5000000"
                    :slider-max="loanType === 'home' ? 1000000 : 100000"
                    :step="loanType === 'home' ? 5000 : 500"
                    show-slider
                />

                <NumberInput
                    v-model="apr"
                    label="Annual Interest Rate (APR)"
                    suffix="%"
                    :min="0"
                    :max="40"
                    :step="0.1"
                    show-slider
                />

                <div class="space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="text-sm font-medium text-slate-700 dark:text-slate-300">Loan Tenure</span>
                        <div class="inline-flex rounded-lg bg-slate-100 dark:bg-slate-800 p-0.5 text-xs font-semibold">
                            <button
                                type="button"
                                @click="switchUnit('years')"
                                :class="['rounded-md px-2.5 py-1 cursor-pointer', tenureUnit === 'years' ? 'bg-white dark:bg-slate-900 shadow-xs' : 'text-slate-500']"
                            >
                                Years
                            </button>
                            <button
                                type="button"
                                @click="switchUnit('months')"
                                :class="['rounded-md px-2.5 py-1 cursor-pointer', tenureUnit === 'months' ? 'bg-white dark:bg-slate-900 shadow-xs' : 'text-slate-500']"
                            >
                                Months
                            </button>
                        </div>
                    </div>
                    <NumberInput
                        v-model="tenureValue"
                        :label="tenureUnit === 'years' ? 'Term in Years' : 'Term in Months'"
                        :suffix="tenureUnit === 'years' ? 'yrs' : 'mo'"
                        :min="1"
                        :max="tenureUnit === 'years' ? 40 : 480"
                        :step="1"
                        show-slider
                    />
                </div>

                <CopyResetBar :copy-text="copyText" @reset="reset" />
            </div>

            <div class="space-y-6">
                <div class="rounded-2xl bg-slate-50 dark:bg-slate-950/60 border border-slate-200 dark:border-slate-800 p-5">
                    <div class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                        Monthly Payment
                    </div>
                    <div class="mt-1 text-3xl sm:text-4xl font-extrabold text-brand-600 dark:text-brand-400 tabular-nums">
                        {{ fmtCurrency(monthlyPayment) }}
                    </div>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                        Across {{ months }} monthly repayments
                    </p>

                    <div class="mt-4 grid grid-cols-2 gap-4 pt-4 border-t border-slate-200 dark:border-slate-800">
                        <div>
                            <div class="text-xs text-slate-500 dark:text-slate-400">Total Interest Payable</div>
                            <div class="text-lg font-bold text-rose-600 dark:text-rose-400 tabular-nums">
                                {{ fmtCurrency(totalInterest) }}
                            </div>
                        </div>
                        <div>
                            <div class="text-xs text-slate-500 dark:text-slate-400">Total Payment</div>
                            <div class="text-lg font-bold text-slate-900 dark:text-white tabular-nums">
                                {{ fmtCurrency(totalPayment) }}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200 dark:border-slate-800 p-5">
                    <DonutChart
                        :segments="chartSegments"
                        center-label="Total Repaid"
                        :center-value="fmtCurrency(totalPayment, 0)"
                    />
                </div>
            </div>
        </div>
    </CalculatorLayout>
</template>
