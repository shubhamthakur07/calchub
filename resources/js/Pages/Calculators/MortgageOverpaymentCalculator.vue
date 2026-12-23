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

const marketMode = ref(props.region === 'UK' ? 'UK' : 'US');

const originalLoanAmount = ref(props.region === 'UK' ? 250000 : 300000);
const interestRate = ref(props.region === 'UK' ? 4.75 : 6.5);
const originalTermYears = ref(props.region === 'UK' ? 25 : 30);

const remainingBalance = ref(0);
const remainingTermYears = ref(0);
const remainingTermMonths = ref(0);

const lumpSumAmount = ref(0);
const lumpSumMonth = ref(1);

const recurringMonthlyOverpayment = ref(0);
const recurringStartMonth = ref(1);

const annualOverpaymentAmount = ref(0);
const annualOverpaymentMonth = ref(1);

const switchMarket = (mode) => {
    marketMode.value = mode;
    if (mode === 'UK') {
        setCurrency('GBP');
        originalLoanAmount.value = 250000;
        interestRate.value = 4.75;
        originalTermYears.value = 25;
    } else {
        setCurrency('USD');
        originalLoanAmount.value = 300000;
        interestRate.value = 6.5;
        originalTermYears.value = 30;
    }
    remainingBalance.value = 0;
    remainingTermYears.value = 0;
    remainingTermMonths.value = 0;
};

const reset = () => switchMarket(marketMode.value);

const monthlyRate = computed(() => safeNum(interestRate.value) / 100 / 12);
const originalTermMonths = computed(() => Math.round(safeNum(originalTermYears.value) * 12));
const originalMonthlyPayment = computed(() => {
    const P = safeNum(originalLoanAmount.value);
    const n = originalTermMonths.value;
    const r = monthlyRate.value;
    if (P <= 0 || r === 0) return P / n;
    return (P * r * Math.pow(1 + r, n)) / (Math.pow(1 + r, n) - 1);
});

const useCurrentValues = computed(() => remainingBalance.value > 0 || remainingTermYears.value > 0 || remainingTermMonths.value > 0);

const startBalance = computed(() => useCurrentValues.value ? safeNum(remainingBalance.value) : safeNum(originalLoanAmount.value));
const startTermMonths = computed(() => {
    if (useCurrentValues.value) {
        return Math.round(safeNum(remainingTermYears.value) * 12 + safeNum(remainingTermMonths.value));
    }
    return originalTermMonths.value;
});

const originalSchedule = computed(() => {
    const rows = [];
    let balance = startBalance.value;
    const r = monthlyRate.value;
    const payment = useCurrentValues.value ? originalMonthlyPayment.value : originalMonthlyPayment.value;
    const term = startTermMonths.value;

    for (let m = 1; m <= term; m++) {
        if (balance <= 0) break;
        const interest = r > 0 ? balance * r : 0;
        const principal = Math.min(balance, Math.max(0, payment - interest));
        balance = Math.max(0, balance - principal);
        rows.push({ month: m, payment, principal, interest, balance });
        if (balance <= 0) break;
    }
    return rows;
});

const originalTotalInterest = computed(() => originalSchedule.value.reduce((sum, r) => sum + r.interest, 0));
const originalPayoffMonth = computed(() => originalSchedule.value.length);

const overpaymentSchedule = computed(() => {
    const rows = [];
    let balance = startBalance.value;
    const r = monthlyRate.value;
    const regularPayment = originalMonthlyPayment.value;
    const term = startTermMonths.value;

    const lumpSum = safeNum(lumpSumAmount.value);
    const lumpSumM = Math.max(1, Math.round(safeNum(lumpSumMonth.value)));
    const recurring = safeNum(recurringMonthlyOverpayment.value);
    const recurringStart = Math.max(1, Math.round(safeNum(recurringStartMonth.value)));
    const annual = safeNum(annualOverpaymentAmount.value);
    const annualMonth = Math.max(1, Math.round(safeNum(annualOverpaymentMonth.value)));

    for (let m = 1; m <= term + 600; m++) {
        if (balance <= 0) break;

        let overpaymentThisMonth = 0;

        if (m === lumpSumM && lumpSum > 0) {
            overpaymentThisMonth += lumpSum;
        }

        if (m >= recurringStart && recurring > 0) {
            overpaymentThisMonth += recurring;
        }

        if (annual > 0 && ((m - annualMonth) % 12 === 0) && m >= annualMonth) {
            overpaymentThisMonth += annual;
        }

        const interest = r > 0 ? balance * r : 0;
        const principal = Math.min(balance, Math.max(0, regularPayment - interest + overpaymentThisMonth));
        balance = Math.max(0, balance - principal);

        rows.push({
            month: m,
            payment: regularPayment,
            overpayment: overpaymentThisMonth,
            principal,
            interest,
            balance,
        });

        if (balance <= 0) break;
    }
    return rows;
});

const overpaymentTotalInterest = computed(() => overpaymentSchedule.value.reduce((sum, r) => sum + r.interest, 0));
const overpaymentPayoffMonth = computed(() => overpaymentSchedule.value.length);
const monthsSaved = computed(() => originalPayoffMonth.value - overpaymentPayoffMonth.value);
const interestSaved = computed(() => originalTotalInterest.value - overpaymentTotalInterest.value);
const newTermYears = computed(() => Math.floor(overpaymentPayoffMonth.value / 12));
const newTermMonths = computed(() => overpaymentPayoffMonth.value % 12);

const copyText = computed(() => [
    `Mortgage Overpayment Analysis (${marketMode.value})`,
    `Original Loan: ${fmtCurrency(originalLoanAmount.value, 0)}`,
    `Interest Rate: ${interestRate.value}%`,
    `Original Term: ${originalTermYears.value} years`,
    `Regular Monthly Payment: ${fmtCurrency(originalMonthlyPayment.value)}`,
    `Original Total Interest: ${fmtCurrency(originalTotalInterest.value, 0)}`,
    `Original Payoff: ${originalPayoffMonth.value} months`,
    `---`,
    useCurrentValues.value ? `Starting from Balance: ${fmtCurrency(startBalance.value, 0)}, Remaining Term: ${startTermMonths.value} months` : '',
    lumpSumAmount.value > 0 ? `Lump Sum: ${fmtCurrency(lumpSumAmount.value, 0)} at month ${lumpSumMonth.value}` : '',
    recurringMonthlyOverpayment.value > 0 ? `Recurring Monthly: ${fmtCurrency(recurringMonthlyOverpayment.value)} from month ${recurringStartMonth.value}` : '',
    annualOverpaymentAmount.value > 0 ? `Annual: ${fmtCurrency(annualOverpaymentAmount.value, 0)} each month ${annualOverpaymentMonth.value}` : '',
    `---`,
    `New Payoff: ${overpaymentPayoffMonth.value} months (${newTermYears.value}y ${newTermMonths.value}m)`,
    `Months Saved: ${monthsSaved.value}`,
    `Interest Saved: ${fmtCurrency(interestSaved.value, 0)}`,
    `New Total Interest: ${fmtCurrency(overpaymentTotalInterest.value, 0)}`,
].filter(Boolean).join('\n'));
</script>

<template>
    <CalculatorLayout :calculator="calculator" :related="related" :seo="seo" :region="region">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <div class="inline-flex rounded-xl bg-slate-100 dark:bg-slate-800 p-1 w-full sm:w-auto">
                <button
                    type="button"
                    @click="switchMarket('US')"
                    :class="[
                        'rounded-lg px-3 sm:px-4 py-1.5 text-sm font-semibold transition cursor-pointer flex-1 sm:flex-initial text-center min-h-[44px]',
                        marketMode === 'US'
                            ? 'bg-white dark:bg-slate-900 text-slate-900 dark:text-white shadow-xs'
                            : 'text-slate-500 dark:text-slate-400',
                    ]"
                >
                    🇺🇸 US ($)
                </button>
                <button
                    type="button"
                    @click="switchMarket('UK')"
                    :class="[
                        'rounded-lg px-3 sm:px-4 py-1.5 text-sm font-semibold transition cursor-pointer flex-1 sm:flex-initial text-center min-h-[44px]',
                        marketMode === 'UK'
                            ? 'bg-white dark:bg-slate-900 text-slate-900 dark:text-white shadow-xs'
                            : 'text-slate-500 dark:text-slate-400',
                    ]"
                >
                    🇬🇧 UK (£)
                </button>
            </div>
            <span class="text-xs text-slate-500 dark:text-slate-400">
                Active currency: <strong>{{ activeCurrency.label }}</strong>
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 sm:gap-8">
            <div class="space-y-5">
                <div class="rounded-xl bg-slate-50 dark:bg-slate-950/50 border border-slate-200 dark:border-slate-800 p-4 space-y-4">
                    <h3 class="font-bold text-slate-900 dark:text-white">Original Mortgage Details</h3>
                    <NumberInput
                        v-model="originalLoanAmount"
                        :label="marketMode === 'UK' ? 'Original Loan Amount' : 'Original Loan Amount'"
                        :prefix="activeCurrency.symbol"
                        :min="10000"
                        :max="10000000"
                        :slider-max="500000"
                        :step="5000"
                        show-slider
                    />
                    <NumberInput
                        v-model="interestRate"
                        label="Interest Rate (APR)"
                        suffix="%"
                        :min="0"
                        :max="15"
                        :step="0.05"
                        show-slider
                    />
                    <NumberInput
                        v-model="originalTermYears"
                        label="Original Term"
                        suffix="yrs"
                        :min="5"
                        :max="40"
                        :step="1"
                        show-slider
                    />
                    <div class="text-sm text-slate-600 dark:text-slate-400">
                        Regular Monthly P&I: <strong>{{ fmtCurrency(originalMonthlyPayment) }}</strong>
                    </div>
                </div>

                <div class="rounded-xl bg-slate-50 dark:bg-slate-950/50 border border-slate-200 dark:border-slate-800 p-4 space-y-4">
                    <h3 class="font-bold text-slate-900 dark:text-white">Current Status (Optional)</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Leave blank to calculate from original terms</p>
                    <NumberInput
                        v-model="remainingBalance"
                        label="Remaining Balance"
                        :prefix="activeCurrency.symbol"
                        :min="0"
                        :max="10000000"
                        :step="1000"
                    />
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <NumberInput
                            v-model="remainingTermYears"
                            label="Remaining Years"
                            suffix="yrs"
                            :min="0"
                            :max="40"
                            :step="1"
                        />
                        <NumberInput
                            v-model="remainingTermMonths"
                            label="Remaining Months"
                            suffix="mo"
                            :min="0"
                            :max="11"
                            :step="1"
                        />
                    </div>
                </div>

                <div class="rounded-xl bg-blue-50 dark:bg-blue-950/20 border border-blue-200 dark:border-blue-800/50 p-4 space-y-4">
                    <h3 class="font-bold text-slate-900 dark:text-white">Overpayment Options</h3>
                    <div class="space-y-3">
                        <NumberInput
                            v-model="lumpSumAmount"
                            label="One-Time Lump Sum"
                            :prefix="activeCurrency.symbol"
                            :hint="lumpSumAmount > 0 ? `Applied at month ${lumpSumMonth}` : 'e.g., bonus, inheritance, tax refund'"
                            :min="0"
                            :max="1000000"
                            :step="1000"
                        />
                        <NumberInput
                            v-model="lumpSumMonth"
                            label="Lump Sum Month"
                            suffix="mo"
                            :min="1"
                            :max="600"
                            :step="1"
                        />
                    </div>
                    <div class="pt-3 border-t border-blue-200 dark:border-blue-800 space-y-3">
                        <NumberInput
                            v-model="recurringMonthlyOverpayment"
                            label="Recurring Monthly Overpayment"
                            :prefix="activeCurrency.symbol"
                            hint="Applied every month from start month"
                            :min="0"
                            :max="50000"
                            :step="50"
                        />
                        <NumberInput
                            v-model="recurringStartMonth"
                            label="Start Month"
                            suffix="mo"
                            :min="1"
                            :max="600"
                            :step="1"
                        />
                    </div>
                    <div class="pt-3 border-t border-blue-200 dark:border-blue-800 space-y-3">
                        <NumberInput
                            v-model="annualOverpaymentAmount"
                            label="Annual Overpayment"
                            :prefix="activeCurrency.symbol"
                            hint="Applied once per year on the selected month"
                            :min="0"
                            :max="1000000"
                            :step="500"
                        />
                        <NumberInput
                            v-model="annualOverpaymentMonth"
                            label="Annual Month"
                            suffix="mo"
                            :min="1"
                            :max="12"
                            :step="1"
                        />
                    </div>
                </div>

                <CopyResetBar :copy-text="copyText" @reset="reset" />
            </div>

            <div class="space-y-6">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="rounded-2xl bg-slate-50 dark:bg-slate-950/60 border border-slate-200 dark:border-slate-800 p-5">
                        <div class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                            Original Payoff
                        </div>
                        <div class="mt-1 text-2xl sm:text-3xl md:text-4xl font-extrabold tracking-tight text-slate-600 dark:text-slate-400 tabular-nums">
                            {{ originalPayoffMonth }} months
                        </div>
                        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                            ~{{ Math.floor(originalPayoffMonth / 12 ) }}y {{ originalPayoffMonth % 12 }}m
                        </p>
                    </div>
                    <div class="rounded-2xl bg-emerald-50/50 dark:bg-emerald-950/20 border border-emerald-200 dark:border-emerald-800/50 p-5">
                        <div class="text-xs font-semibold uppercase tracking-wide text-emerald-700 dark:text-emerald-400">
                            New Payoff with Overpayments
                        </div>
                        <div class="mt-1 text-2xl sm:text-3xl md:text-4xl font-extrabold tracking-tight text-emerald-600 dark:text-emerald-400 tabular-nums">
                            {{ overpaymentPayoffMonth }} months
                        </div>
                        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                            ~{{ newTermYears }}y {{ newTermMonths }}m
                        </p>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="rounded-2xl bg-amber-50/50 dark:bg-amber-950/20 border border-amber-200 dark:border-amber-800/50 p-5 text-center">
                        <div class="text-xs font-semibold uppercase tracking-wide text-amber-700 dark:text-amber-400">
                            Months Saved
                        </div>
                        <div class="mt-1 text-2xl sm:text-3xl font-extrabold tracking-tight text-amber-600 dark:text-amber-400 tabular-nums">
                            {{ monthsSaved }}
                        </div>
                    </div>
                    <div class="rounded-2xl bg-emerald-50/50 dark:bg-emerald-950/20 border border-emerald-200 dark:border-emerald-800/50 p-5 text-center">
                        <div class="text-xs font-semibold uppercase tracking-wide text-emerald-700 dark:text-emerald-400">
                            Interest Saved
                        </div>
                        <div class="mt-1 text-2xl sm:text-3xl font-extrabold tracking-tight text-emerald-600 dark:text-emerald-400 tabular-nums">
                            {{ fmtCurrency(interestSaved, 0) }}
                        </div>
                    </div>
                    <div class="rounded-2xl bg-blue-50/50 dark:bg-blue-950/20 border border-blue-200 dark:border-blue-800/50 p-5 text-center">
                        <div class="text-xs font-semibold uppercase tracking-wide text-blue-700 dark:text-blue-400">
                            New Total Interest
                        </div>
                        <div class="mt-1 text-2xl sm:text-3xl font-extrabold tracking-tight text-blue-600 dark:text-blue-400 tabular-nums">
                            {{ fmtCurrency(overpaymentTotalInterest, 0) }}
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200 dark:border-slate-800 p-5 space-y-4">
                    <h3 class="font-bold text-slate-900 dark:text-white">Comparison Summary</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                        <div class="rounded-lg bg-slate-50 dark:bg-slate-800/50 p-3">
                            <div class="text-xs text-slate-500 dark:text-slate-400">Original Total Interest</div>
                            <div class="font-bold text-slate-600 dark:text-slate-400 tabular-nums">{{ fmtCurrency(originalTotalInterest, 0) }}</div>
                        </div>
                        <div class="rounded-lg bg-emerald-50 dark:bg-emerald-900/30 p-3">
                            <div class="text-xs text-slate-500 dark:text-slate-400">New Total Interest</div>
                            <div class="font-bold text-emerald-700 dark:text-emerald-400 tabular-nums">{{ fmtCurrency(overpaymentTotalInterest, 0) }}</div>
                        </div>
                        <div class="rounded-lg bg-slate-50 dark:bg-slate-800/50 p-3">
                            <div class="text-xs text-slate-500 dark:text-slate-400">Interest Saved</div>
                            <div class="font-bold text-amber-600 dark:text-amber-400 tabular-nums">{{ fmtCurrency(interestSaved, 0) }}</div>
                        </div>
                        <div class="rounded-lg bg-blue-50 dark:bg-blue-900/30 p-3">
                            <div class="text-xs text-slate-500 dark:text-slate-400">Term Reduction</div>
                            <div class="font-bold text-blue-600 dark:text-blue-400 tabular-nums">{{ monthsSaved }} months</div>
                        </div>
                    </div>
                </div>

                <div class="rounded-xl bg-amber-50 dark:bg-amber-950/30 border border-amber-200 dark:border-amber-800/50 p-4 text-sm text-amber-800 dark:text-amber-300">
                    <p class="font-semibold">⚠️ Disclaimer: Estimates only.</p>
                    <p class="mt-1">This calculator assumes penalty-free overpayments. Many UK fixed-rate mortgages allow up to 10% of the outstanding balance per year without Early Repayment Charges (ERCs). Exceeding this may trigger fees of 1%–5%. US mortgages typically have no prepayment penalty. Check your mortgage terms before making overpayments. This tool does not account for offset mortgages, rate changes, or fees.</p>
                </div>
            </div>
        </div>
    </CalculatorLayout>
</template>