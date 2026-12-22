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

const { activeCurrency, fmtCurrency, setCurrency } = useLocale(props.region);

const marketMode = ref(props.region === 'UK' ? 'UK' : 'US');
const homePrice = ref(props.region === 'UK' ? 300000 : 350000);
const downPaymentPct = ref(props.region === 'UK' ? 10 : 20);
const loanTermYears = ref(props.region === 'UK' ? 25 : 30);
const interestRate = ref(props.region === 'UK' ? 4.75 : 6.5);
const annualPropertyTax = ref(props.region === 'UK' ? 0 : 3500);
const annualInsurance = ref(props.region === 'UK' ? 350 : 1200);
const pmiRate = ref(0.5);
const showFullSchedule = ref(false);

const switchMarket = (mode) => {
    marketMode.value = mode;
    if (mode === 'UK') {
        setCurrency('GBP');
        homePrice.value = 300000;
        downPaymentPct.value = 10;
        loanTermYears.value = 25;
        interestRate.value = 4.75;
        annualPropertyTax.value = 0;
        annualInsurance.value = 350;
        pmiRate.value = 0;
    } else {
        setCurrency('USD');
        homePrice.value = 350000;
        downPaymentPct.value = 20;
        loanTermYears.value = 30;
        interestRate.value = 6.5;
        annualPropertyTax.value = 3500;
        annualInsurance.value = 1200;
        pmiRate.value = 0.5;
    }
};

const reset = () => switchMarket(marketMode.value);

const depositAmount = computed(() => {
    const price = safeNum(homePrice.value, 0, 0);
    const pct = safeNum(downPaymentPct.value, 0, 0, 99);
    return (price * pct) / 100;
});

const loanPrincipal = computed(() => Math.max(0, safeNum(homePrice.value, 0, 0) - depositAmount.value));

const monthlyPI = computed(() => {
    const P = loanPrincipal.value;
    const n = Math.max(1, Math.round(safeNum(loanTermYears.value, 30, 1, 50) * 12));
    const annualR = safeNum(interestRate.value, 0, 0, 40);
    if (P <= 0) return 0;
    if (annualR === 0) return P / n;
    const r = annualR / 100 / 12;
    const factor = Math.pow(1 + r, n);
    return (P * r * factor) / (factor - 1);
});

const monthlyTax = computed(() => safeNum(annualPropertyTax.value, 0, 0) / 12);
const monthlyInsurance = computed(() => safeNum(annualInsurance.value, 0, 0) / 12);
const pmiApplies = computed(() => marketMode.value === 'US' && safeNum(downPaymentPct.value, 0, 0, 99) < 20 && safeNum(pmiRate.value, 0, 0, 5) > 0);
const monthlyPmi = computed(() => {
    if (!pmiApplies.value) return 0;
    return (loanPrincipal.value * (safeNum(pmiRate.value, 0, 0, 5) / 100)) / 12;
});
const totalMonthly = computed(() => monthlyPI.value + monthlyTax.value + monthlyInsurance.value + monthlyPmi.value);

const totalMonths = computed(() => Math.max(1, Math.round(safeNum(loanTermYears.value, 30, 1, 50) * 12)));
const totalPaymentsPI = computed(() => monthlyPI.value * totalMonths.value);
const totalInterest = computed(() => Math.max(0, totalPaymentsPI.value - loanPrincipal.value));
const totalCostWithDeposit = computed(() => safeNum(homePrice.value, 0, 0) + totalInterest.value);

const amortization = computed(() => {
    const rows = [];
    let balance = loanPrincipal.value;
    const r = safeNum(interestRate.value, 0, 0, 40) / 100 / 12;
    const years = Math.max(1, Math.round(safeNum(loanTermYears.value, 30, 1, 50)));
    const pi = monthlyPI.value;

    for (let y = 1; y <= years; y++) {
        let yearInterest = 0;
        let yearPrincipal = 0;
        for (let m = 1; m <= 12; m++) {
            if (balance <= 0) break;
            const interest = r > 0 ? balance * r : 0;
            const principal = Math.min(balance, Math.max(0, pi - interest));
            yearInterest += interest;
            yearPrincipal += principal;
            balance = Math.max(0, balance - principal);
        }
        rows.push({
            year: y,
            principal: yearPrincipal,
            interest: yearInterest,
            balance,
        });
    }
    return rows;
});

const visibleSchedule = computed(() =>
    showFullSchedule.value ? amortization.value : amortization.value.slice(0, 10)
);

const chartSegments = computed(() => [
    {
        label: 'Principal Loan',
        value: loanPrincipal.value,
        formatted: fmtCurrency(loanPrincipal.value, 0),
        color: '#1665e8',
    },
    {
        label: 'Total Interest',
        value: totalInterest.value,
        formatted: fmtCurrency(totalInterest.value, 0),
        color: '#f59e0b',
    },
    ...(depositAmount.value > 0
        ? [{
            label: marketMode.value === 'UK' ? 'Deposit' : 'Down Payment',
            value: depositAmount.value,
            formatted: fmtCurrency(depositAmount.value, 0),
            color: '#10b981',
        }]
        : []),
]);

const copyText = computed(() =>
    [
        `Mortgage Estimate (${marketMode.value} Mode)`,
        `Home Price: ${fmtCurrency(homePrice.value, 0)}`,
        `${marketMode.value === 'UK' ? 'Deposit' : 'Down Payment'} (${downPaymentPct.value}%): ${fmtCurrency(depositAmount.value, 0)}`,
        `Loan Amount: ${fmtCurrency(loanPrincipal.value, 0)}`,
        `Monthly Principal & Interest: ${fmtCurrency(monthlyPI.value)}`,
        ...(monthlyPmi.value > 0 ? [`Est. Monthly PMI: ${fmtCurrency(monthlyPmi.value)}`] : []),
        `Est. Total Monthly Payment: ${fmtCurrency(totalMonthly.value)}`,
        `Total Interest Paid: ${fmtCurrency(totalInterest.value, 0)}`,
        `Total Cost (with Deposit): ${fmtCurrency(totalCostWithDeposit.value, 0)}`,
    ].join('\n')
);
</script>

<template>
    <CalculatorLayout :calculator="calculator" :related="related" :seo="seo" :region="region">
        <!-- Market Mode Toggle -->
        <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <div class="inline-flex rounded-xl bg-slate-100 dark:bg-slate-800 p-1">
                <button
                    type="button"
                    @click="switchMarket('US')"
                    :class="[
                        'rounded-lg px-4 py-1.5 text-sm font-semibold transition cursor-pointer',
                        marketMode === 'US'
                            ? 'bg-white dark:bg-slate-900 text-slate-900 dark:text-white shadow-xs'
                            : 'text-slate-500 dark:text-slate-400',
                    ]"
                >
                    🇺🇸 US Mortgage ($)
                </button>
                <button
                    type="button"
                    @click="switchMarket('UK')"
                    :class="[
                        'rounded-lg px-4 py-1.5 text-sm font-semibold transition cursor-pointer',
                        marketMode === 'UK'
                            ? 'bg-white dark:bg-slate-900 text-slate-900 dark:text-white shadow-xs'
                            : 'text-slate-500 dark:text-slate-400',
                    ]"
                >
                    🇬🇧 UK Mortgage (£)
                </button>
            </div>
            <span class="text-xs text-slate-500 dark:text-slate-400">
                Active currency: <strong>{{ activeCurrency.label }}</strong>
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Inputs -->
            <div class="space-y-5">
                <NumberInput
                    v-model="homePrice"
                    :label="marketMode === 'UK' ? 'Property Price' : 'Home Price'"
                    :prefix="activeCurrency.symbol"
                    :min="10000"
                    :max="10000000"
                    :slider-max="1500000"
                    :step="5000"
                    show-slider
                />

                <NumberInput
                    v-model="downPaymentPct"
                    :label="marketMode === 'UK' ? 'Deposit (%)' : 'Down Payment (%)'"
                    :hint="fmtCurrency(depositAmount, 0)"
                    suffix="%"
                    :min="0"
                    :max="90"
                    :step="1"
                    show-slider
                />

                <div class="grid grid-cols-2 gap-4">
                    <NumberInput
                        v-model="loanTermYears"
                        label="Loan Term"
                        suffix="yrs"
                        :min="5"
                        :max="40"
                        :step="1"
                        show-slider
                    />
                    <NumberInput
                        v-model="interestRate"
                        label="Interest Rate"
                        suffix="%"
                        :min="0"
                        :max="15"
                        :step="0.05"
                        show-slider
                    />
                </div>

                <div class="pt-3 border-t border-slate-200 dark:border-slate-800 space-y-4">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                        Optional Annual Housing Costs
                    </p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <NumberInput
                            v-model="annualPropertyTax"
                            :label="marketMode === 'UK' ? 'Council / Tax (yr)' : 'Property Tax (yr)'"
                            :prefix="activeCurrency.symbol"
                            :min="0"
                            :max="100000"
                            :step="100"
                        />
                        <NumberInput
                            v-model="annualInsurance"
                            :label="marketMode === 'UK' ? 'Buildings Ins. (yr)' : 'Home Insurance (yr)'"
                            :prefix="activeCurrency.symbol"
                            :min="0"
                            :max="50000"
                            :step="50"
                        />
                    </div>
                    <div v-if="marketMode === 'US'" class="space-y-1">
                        <NumberInput
                            v-model="pmiRate"
                            label="Est. PMI Rate (yr)"
                            :hint="downPaymentPct < 20 ? `${fmtCurrency(monthlyPmi)}/mo (<20% down)` : 'Waived at 20%+ down'"
                            suffix="%"
                            :min="0"
                            :max="3"
                            :step="0.05"
                        />
                    </div>
                </div>

                <CopyResetBar :copy-text="copyText" @reset="reset" />
            </div>

            <!-- Results -->
            <div class="space-y-6">
                <div class="rounded-2xl bg-slate-50 dark:bg-slate-950/60 border border-slate-200 dark:border-slate-800 p-5">
                    <div class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                        Estimated Monthly Payment
                    </div>
                    <div class="mt-1 text-3xl sm:text-4xl font-extrabold tracking-tight text-brand-600 dark:text-brand-400 tabular-nums">
                        {{ fmtCurrency(totalMonthly) }}
                    </div>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400 tabular-nums">
                        Principal &amp; Interest: {{ fmtCurrency(monthlyPI) }}
                        <span v-if="monthlyTax > 0"> + Tax {{ fmtCurrency(monthlyTax) }}</span>
                        <span v-if="monthlyInsurance > 0"> + Ins. {{ fmtCurrency(monthlyInsurance) }}</span>
                        <span v-if="monthlyPmi > 0"> + PMI {{ fmtCurrency(monthlyPmi) }}</span>
                    </p>

                    <div class="mt-4 grid grid-cols-3 gap-3 border-t border-slate-200 dark:border-slate-800 pt-4 text-center sm:text-left">
                        <div>
                            <div class="text-[11px] font-medium text-slate-500 dark:text-slate-400">Loan Amount</div>
                            <div class="text-sm font-bold text-slate-900 dark:text-white tabular-nums">
                                {{ fmtCurrency(loanPrincipal, 0) }}
                            </div>
                        </div>
                        <div>
                            <div class="text-[11px] font-medium text-slate-500 dark:text-slate-400">Total Interest</div>
                            <div class="text-sm font-bold text-amber-600 dark:text-amber-400 tabular-nums">
                                {{ fmtCurrency(totalInterest, 0) }}
                            </div>
                        </div>
                        <div>
                            <div class="text-[11px] font-medium text-slate-500 dark:text-slate-400">Total Cost</div>
                            <div class="text-sm font-bold text-slate-900 dark:text-white tabular-nums">
                                {{ fmtCurrency(totalCostWithDeposit, 0) }}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200 dark:border-slate-800 p-5">
                    <DonutChart
                        :segments="chartSegments"
                        center-label="Total Cost"
                        :center-value="fmtCurrency(totalCostWithDeposit, 0)"
                    />
                </div>
            </div>
        </div>

        <!-- Amortization Schedule -->
        <div class="mt-8 pt-6 border-t border-slate-200 dark:border-slate-800">
            <div class="flex items-center justify-between gap-3 mb-3">
                <h2 class="text-base font-bold text-slate-900 dark:text-white">
                    Yearly Amortization Schedule
                </h2>
                <button
                    v-if="amortization.length > 10"
                    type="button"
                    @click="showFullSchedule = !showFullSchedule"
                    class="text-xs font-semibold text-brand-600 dark:text-brand-400 hover:underline cursor-pointer"
                >
                    {{ showFullSchedule ? 'Show first 10 years' : `Show all ${amortization.length} years` }}
                </button>
            </div>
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
                        <tr v-for="row in visibleSchedule" :key="row.year" class="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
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
