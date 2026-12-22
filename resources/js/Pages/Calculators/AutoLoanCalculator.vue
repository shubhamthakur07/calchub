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

const vehiclePrice = ref(props.region === 'UK' ? 24000 : 32000);
const downPayment = ref(props.region === 'UK' ? 3000 : 5000);
const tradeInValue = ref(0);
const salesTaxPct = ref(props.region === 'UK' ? 0 : 6.5);
const apr = ref(props.region === 'UK' ? 7.9 : 6.49);
const termMonths = ref(60);

const termPresets = [36, 48, 60, 72, 84];

const reset = () => {
    vehiclePrice.value = props.region === 'UK' ? 24000 : 32000;
    downPayment.value = props.region === 'UK' ? 3000 : 5000;
    tradeInValue.value = 0;
    salesTaxPct.value = props.region === 'UK' ? 0 : 6.5;
    apr.value = props.region === 'UK' ? 7.9 : 6.49;
    termMonths.value = 60;
};

const taxableAmount = computed(() =>
    Math.max(0, safeNum(vehiclePrice.value, 0, 0) - safeNum(tradeInValue.value, 0, 0))
);
const salesTaxAmount = computed(() => taxableAmount.value * (safeNum(salesTaxPct.value, 0, 0, 30) / 100));
const loanAmount = computed(() =>
    Math.max(
        0,
        safeNum(vehiclePrice.value, 0, 0) + salesTaxAmount.value - safeNum(downPayment.value, 0, 0) - safeNum(tradeInValue.value, 0, 0)
    )
);

const monthlyPayment = computed(() => {
    const P = loanAmount.value;
    const n = Math.max(1, Math.round(safeNum(termMonths.value, 60, 1, 120)));
    const annualR = safeNum(apr.value, 0, 0, 50);
    if (P <= 0) return 0;
    if (annualR === 0) return P / n;
    const r = annualR / 100 / 12;
    const factor = Math.pow(1 + r, n);
    return (P * r * factor) / (factor - 1);
});

const totalLoanPayments = computed(() => monthlyPayment.value * Math.max(1, Math.round(safeNum(termMonths.value, 60, 1, 120))));
const totalInterest = computed(() => Math.max(0, totalLoanPayments.value - loanAmount.value));
const totalVehicleCost = computed(() => safeNum(vehiclePrice.value, 0, 0) + salesTaxAmount.value + totalInterest.value);

const chartSegments = computed(() => [
    { label: 'Financed Principal', value: loanAmount.value, formatted: fmtCurrency(loanAmount.value, 0), color: '#1665e8' },
    { label: 'Total Interest', value: totalInterest.value, formatted: fmtCurrency(totalInterest.value, 0), color: '#f59e0b' },
    ...(downPayment.value + tradeInValue.value > 0
        ? [{
            label: 'Down + Trade-In',
            value: safeNum(downPayment.value, 0, 0) + safeNum(tradeInValue.value, 0, 0),
            formatted: fmtCurrency(safeNum(downPayment.value, 0, 0) + safeNum(tradeInValue.value, 0, 0), 0),
            color: '#10b981',
        }]
        : []),
]);

const amortization = computed(() => {
    const rows = [];
    let balance = loanAmount.value;
    const months = Math.max(1, Math.round(safeNum(termMonths.value, 60, 1, 120)));
    const r = safeNum(apr.value, 0, 0, 50) / 100 / 12;
    const pmt = monthlyPayment.value;
    const years = Math.ceil(months / 12);

    for (let y = 1; y <= years; y++) {
        let yearInterest = 0;
        let yearPrincipal = 0;
        const limit = y === years ? (months % 12 || 12) : 12;
        for (let m = 1; m <= limit; m++) {
            if (balance <= 0) break;
            const interest = r > 0 ? balance * r : 0;
            const principal = Math.min(balance, Math.max(0, pmt - interest));
            yearInterest += interest;
            yearPrincipal += principal;
            balance = Math.max(0, balance - principal);
        }
        rows.push({ year: y, principal: yearPrincipal, interest: yearInterest, balance });
    }
    return rows;
});

const copyText = computed(() =>
    [
        `Auto / Car Loan Summary`,
        `Vehicle Price: ${fmtCurrency(vehiclePrice.value, 0)}`,
        `Down Payment: ${fmtCurrency(downPayment.value, 0)}`,
        `Trade-In Value: ${fmtCurrency(tradeInValue.value, 0)}`,
        `Sales Tax (${salesTaxPct.value}%): ${fmtCurrency(salesTaxAmount.value)}`,
        `Amount Financed: ${fmtCurrency(loanAmount.value, 0)}`,
        `APR: ${apr.value}% · Term: ${termMonths.value} months`,
        `Monthly Payment: ${fmtCurrency(monthlyPayment.value)}`,
        `Total Interest: ${fmtCurrency(totalInterest.value)}`,
        `Total Cost: ${fmtCurrency(totalVehicleCost.value, 0)}`,
    ].join('\n')
);
</script>

<template>
    <CalculatorLayout :calculator="calculator" :related="related" :seo="seo" :region="region">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="space-y-5">
                <NumberInput
                    v-model="vehiclePrice"
                    label="Vehicle Price"
                    :prefix="activeCurrency.symbol"
                    :min="1000"
                    :max="500000"
                    :slider-max="100000"
                    :step="500"
                    show-slider
                />

                <div class="grid grid-cols-2 gap-4">
                    <NumberInput
                        v-model="downPayment"
                        label="Down Payment"
                        :prefix="activeCurrency.symbol"
                        :min="0"
                        :max="500000"
                        :step="250"
                    />
                    <NumberInput
                        v-model="tradeInValue"
                        label="Trade-In Value"
                        :prefix="activeCurrency.symbol"
                        :min="0"
                        :max="500000"
                        :step="250"
                    />
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <NumberInput
                        v-model="apr"
                        label="Interest Rate (APR)"
                        suffix="%"
                        :min="0"
                        :max="30"
                        :step="0.05"
                        show-slider
                    />
                    <NumberInput
                        v-model="salesTaxPct"
                        label="Sales Tax (optional)"
                        :hint="fmtCurrency(salesTaxAmount)"
                        suffix="%"
                        :min="0"
                        :max="25"
                        :step="0.25"
                    />
                </div>

                <div class="space-y-2">
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300">
                        Loan Term: <strong class="tabular-nums">{{ termMonths }} months</strong>
                        <span class="text-xs text-slate-500 ml-1">({{ (termMonths / 12).toFixed(1) }} yrs)</span>
                    </label>
                    <div class="flex flex-wrap gap-2">
                        <button
                            v-for="t in termPresets"
                            :key="t"
                            type="button"
                            @click="termMonths = t"
                            :class="[
                                'rounded-lg px-3 py-1.5 text-xs font-semibold transition cursor-pointer',
                                termMonths === t
                                    ? 'bg-brand-600 text-white'
                                    : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700',
                            ]"
                        >
                            {{ t }} mo
                        </button>
                    </div>
                </div>

                <CopyResetBar :copy-text="copyText" @reset="reset" />
            </div>

            <div class="space-y-6">
                <div class="rounded-2xl bg-slate-50 dark:bg-slate-950/60 border border-slate-200 dark:border-slate-800 p-5">
                    <div class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                        Estimated Monthly Payment
                    </div>
                    <div class="mt-1 text-3xl sm:text-4xl font-extrabold tracking-tight text-brand-600 dark:text-brand-400 tabular-nums">
                        {{ fmtCurrency(monthlyPayment) }}
                    </div>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400 tabular-nums">
                        {{ termMonths }} payments at {{ apr }}% APR
                    </p>

                    <div class="mt-4 grid grid-cols-3 gap-3 border-t border-slate-200 dark:border-slate-800 pt-4 text-center sm:text-left">
                        <div>
                            <div class="text-[11px] font-medium text-slate-500 dark:text-slate-400">Loan Amount</div>
                            <div class="text-sm font-bold text-slate-900 dark:text-white tabular-nums">{{ fmtCurrency(loanAmount, 0) }}</div>
                        </div>
                        <div>
                            <div class="text-[11px] font-medium text-slate-500 dark:text-slate-400">Total Interest</div>
                            <div class="text-sm font-bold text-amber-600 dark:text-amber-400 tabular-nums">{{ fmtCurrency(totalInterest, 0) }}</div>
                        </div>
                        <div>
                            <div class="text-[11px] font-medium text-slate-500 dark:text-slate-400">Total Cost</div>
                            <div class="text-sm font-bold text-slate-900 dark:text-white tabular-nums">{{ fmtCurrency(totalVehicleCost, 0) }}</div>
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200 dark:border-slate-800 p-5">
                    <DonutChart
                        :segments="chartSegments"
                        center-label="Total Vehicle Cost"
                        :center-value="fmtCurrency(totalVehicleCost, 0)"
                    />
                </div>
            </div>
        </div>

        <div class="mt-8 pt-6 border-t border-slate-200 dark:border-slate-800">
            <h2 class="text-base font-bold text-slate-900 dark:text-white mb-3">
                Yearly Amortization Breakdown
            </h2>
            <div class="overflow-x-auto rounded-xl border border-slate-200 dark:border-slate-800">
                <table class="w-full text-sm text-left tabular-nums">
                    <thead class="bg-slate-50 dark:bg-slate-800/70 text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                        <tr>
                            <th class="px-4 py-2.5">Year</th>
                            <th class="px-4 py-2.5 text-right">Principal Paid</th>
                            <th class="px-4 py-2.5 text-right">Interest Paid</th>
                            <th class="px-4 py-2.5 text-right">Remaining Balance</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                        <tr v-for="row in amortization" :key="row.year" class="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                            <td class="px-4 py-2 font-medium">Year {{ row.year }}</td>
                            <td class="px-4 py-2 text-right text-brand-600 dark:text-brand-400 font-medium">{{ fmtCurrency(row.principal, 0) }}</td>
                            <td class="px-4 py-2 text-right text-amber-600 dark:text-amber-400">{{ fmtCurrency(row.interest, 0) }}</td>
                            <td class="px-4 py-2 text-right font-semibold">{{ fmtCurrency(row.balance, 0) }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </CalculatorLayout>
</template>
