<script setup>
import { ref, computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import CalculatorLayout from '@/Components/CalculatorLayout.vue';
import NumberInput from '@/Components/NumberInput.vue';
import CopyResetBar from '@/Components/CopyResetBar.vue';
import { safeNum } from '@/utils/formatters';

const props = defineProps({
    calculator: Object,
    related: Array,
    seo: Object,
    region: String,
});

const fmtUSD = (val, decimals = 0) =>
    new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD',
        minimumFractionDigits: decimals,
        maximumFractionDigits: decimals,
    }).format(Number.isFinite(val) ? val : 0);

const filingStatus = ref('single'); // single | married | mfs
const workerType = ref('w2'); // w2 | self-employed
const qualifiedTips = ref(18000);
const netBusinessIncome = ref(35000);
const magi = ref(52000);
const marginalRate = ref(12);

const brackets = [10, 12, 22, 24, 32, 35, 37];

const routePrefix = computed(() => (props.region === 'UK' ? '/uk' : ''));

const reset = () => {
    filingStatus.value = 'single';
    workerType.value = 'w2';
    qualifiedTips.value = 18000;
    netBusinessIncome.value = 35000;
    magi.value = 52000;
    marginalRate.value = 12;
};

const isEligibleStatus = computed(() => filingStatus.value !== 'mfs');

const maxCap = computed(() => (isEligibleStatus.value ? 25000 : 0));

const phaseoutThreshold = computed(() => (filingStatus.value === 'married' ? 300000 : 150000));

const phaseoutReduction = computed(() => {
    if (!isEligibleStatus.value) return 0;
    const excess = Math.max(0, safeNum(magi.value, 0, 0) - phaseoutThreshold.value);
    if (excess <= 0) return 0;
    return Math.ceil(excess / 1000) * 100;
});

const rawTips = computed(() => safeNum(qualifiedTips.value, 0, 0));

const selfEmployedCap = computed(() =>
    workerType.value === 'self-employed' ? Math.max(0, safeNum(netBusinessIncome.value, 0, 0)) : Infinity
);

const cappedTips = computed(() => Math.min(rawTips.value, maxCap.value, selfEmployedCap.value));

const allowedDeduction = computed(() => {
    if (!isEligibleStatus.value) return 0;
    return Math.max(0, cappedTips.value - phaseoutReduction.value);
});

const nonDeductibleTips = computed(() => Math.max(0, rawTips.value - allowedDeduction.value));

const estimatedFederalSavings = computed(() => allowedDeduction.value * (safeNum(marginalRate.value, 12, 0, 37) / 100));

const ficaTaxStillOwed = computed(() => {
    const rate = workerType.value === 'self-employed' ? 0.1413 : 0.0765;
    return rawTips.value * rate;
});

const statusLabel = computed(() => {
    if (filingStatus.value === 'married') return 'Married Filing Jointly';
    if (filingStatus.value === 'mfs') return 'Married Filing Separately (Ineligible)';
    return 'Single / Head of Household';
});

const fullyPhasedOutAt = computed(() => (filingStatus.value === 'married' ? 550000 : 400000));

const copyText = computed(() =>
    [
        'No Tax on Tips Calculator Summary (2025–2028 US Federal Deduction)',
        `Filing Status: ${statusLabel.value}`,
        `Worker Type: ${workerType.value === 'self-employed' ? 'Self-Employed (1099)' : 'W-2 Employee'}`,
        `Qualified Reported Tips: ${fmtUSD(rawTips.value)}`,
        `MAGI: ${fmtUSD(magi.value)} (Phaseout starts at ${fmtUSD(phaseoutThreshold.value)})`,
        `Phaseout Reduction: ${fmtUSD(phaseoutReduction.value)}`,
        `Allowed Federal Deduction: ${fmtUSD(allowedDeduction.value)} (Max ${fmtUSD(maxCap.value)})`,
        `Marginal Federal Tax Rate: ${marginalRate.value}%`,
        `Estimated Federal Tax Savings: ${fmtUSD(estimatedFederalSavings.value)}`,
        `Est. FICA / SE Tax Still Owed: ${fmtUSD(ficaTaxStillOwed.value)}`,
    ].join('\n')
);

const resultSummary = computed(() => ({
    title: 'Estimated Federal Tax Savings',
    value: fmtUSD(estimatedFederalSavings.value),
    label: isEligibleStatus.value
        ? `Allowed deduction: ${fmtUSD(allowedDeduction.value)} of ${fmtUSD(rawTips.value)} in reported tips`
        : 'Married Filing Separately is ineligible for this deduction',
    subValue: fmtUSD(allowedDeduction.value),
    subLabel: 'Deductible Tips',
    breakdown: [
        { label: 'Max Cap', value: fmtUSD(maxCap.value) },
        { label: 'Phaseout Cut', value: fmtUSD(phaseoutReduction.value), color: 'text-amber-600 dark:text-amber-400' },
        { label: 'Still Taxable', value: fmtUSD(nonDeductibleTips.value) },
        { label: 'FICA Still Owed', value: fmtUSD(ficaTaxStillOwed.value), color: 'text-rose-600 dark:text-rose-400' },
    ],
    variant: isEligibleStatus.value ? 'success' : 'warning',
    icon: isEligibleStatus.value ? 'check' : 'alert',
}));
</script>

<template>
    <CalculatorLayout
        :calculator="calculator"
        :related="related"
        :seo="seo"
        :region="region"
        :result-summary="resultSummary"
        :show-result-summary="true"
    >
        <!-- Clarification banner linking to bill tip splitter -->
        <div class="mb-6 rounded-xl border border-brand-200 dark:border-brand-800/60 bg-brand-50/70 dark:bg-brand-950/30 px-4 py-3 text-xs sm:text-sm text-brand-900 dark:text-brand-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <span>
                Looking to calculate a restaurant bill tip (15%, 18%, 20%) and split it? That is a separate tool.
            </span>
            <Link
                :href="`${routePrefix}/calculators/tip-calculator`"
                class="font-semibold text-brand-700 dark:text-brand-300 underline underline-offset-2 whitespace-nowrap hover:text-brand-800 dark:hover:text-brand-100"
            >
                Open Bill Tip Calculator →
            </Link>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 sm:gap-8">
            <div class="space-y-5">
                <!-- Filing Status -->
                <div class="space-y-2">
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300">
                        Filing Status (US Federal Return)
                    </label>
                    <select
                        v-model="filingStatus"
                        class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3.5 py-2.5 text-sm font-semibold text-slate-900 dark:text-white focus:border-brand-500 focus:outline-none h-11"
                    >
                        <option value="single">Single / Head of Household ($25,000 cap)</option>
                        <option value="married">Married Filing Jointly ($25,000 combined cap)</option>
                        <option value="mfs">Married Filing Separately (Ineligible — $0)</option>
                    </select>
                </div>

                <!-- Worker Type Toggle -->
                <div class="space-y-2">
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300">
                        Worker Type
                    </label>
                    <div class="inline-flex w-full rounded-xl bg-slate-100 dark:bg-slate-800 p-1">
                        <button
                            type="button"
                            @click="workerType = 'w2'"
                            :class="[
                                'flex-1 rounded-lg px-3 py-2 text-sm font-semibold transition cursor-pointer',
                                workerType === 'w2'
                                    ? 'bg-white dark:bg-slate-900 text-slate-900 dark:text-white shadow-xs'
                                    : 'text-slate-500 dark:text-slate-400',
                            ]"
                        >
                            W-2 Employee
                        </button>
                        <button
                            type="button"
                            @click="workerType = 'self-employed'"
                            :class="[
                                'flex-1 rounded-lg px-3 py-2 text-sm font-semibold transition cursor-pointer',
                                workerType === 'self-employed'
                                    ? 'bg-white dark:bg-slate-900 text-slate-900 dark:text-white shadow-xs'
                                    : 'text-slate-500 dark:text-slate-400',
                            ]"
                        >
                            Self-Employed / 1099
                        </button>
                    </div>
                </div>

                <NumberInput
                    v-model="qualifiedTips"
                    label="Annual Qualified Voluntary Tips"
                    prefix="$"
                    :min="0"
                    :max="250000"
                    :slider-max="50000"
                    :step="250"
                    show-slider
                    hint="Reported on W-2, 1099-NEC/MISC/K, or Form 4137. Exclude mandatory service charges."
                />

                <NumberInput
                    v-if="workerType === 'self-employed'"
                    v-model="netBusinessIncome"
                    label="Net Business Income (Before Tip Deduction)"
                    prefix="$"
                    :min="0"
                    :max="500000"
                    :slider-max="100000"
                    :step="500"
                    show-slider
                    hint="For self-employed filers, deduction cannot exceed net profit from the tipped business."
                />

                <NumberInput
                    v-model="magi"
                    label="Modified Adjusted Gross Income (MAGI)"
                    prefix="$"
                    :min="0"
                    :max="1000000"
                    :slider-max="450000"
                    :step="1000"
                    show-slider
                    :hint="`Phaseout starts at ${fmtUSD(phaseoutThreshold)} and ends at ${fmtUSD(fullyPhasedOutAt)}.`"
                />

                <!-- Marginal Tax Rate -->
                <div class="space-y-2">
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300">
                        Marginal Federal Income Tax Bracket
                    </label>
                    <div class="grid grid-cols-4 sm:grid-cols-7 gap-1.5">
                        <button
                            v-for="r in brackets"
                            :key="r"
                            type="button"
                            @click="marginalRate = r"
                            :class="[
                                'rounded-lg py-2 text-xs font-bold transition cursor-pointer tabular-nums',
                                marginalRate === r
                                    ? 'bg-brand-600 text-white shadow-xs'
                                    : 'bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200 hover:bg-slate-200 dark:hover:bg-slate-700',
                            ]"
                        >
                            {{ r }}%
                        </button>
                    </div>
                </div>

                <CopyResetBar :copy-text="copyText" @reset="reset" />
            </div>

            <div class="space-y-5">
                <div class="rounded-2xl bg-slate-50 dark:bg-slate-950/60 border border-slate-200 dark:border-slate-800 p-6">
                    <div class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                        Estimated Federal Income Tax Savings
                    </div>
                    <div class="mt-1 text-4xl sm:text-5xl font-extrabold tracking-tight text-emerald-600 dark:text-emerald-400 tabular-nums">
                        {{ fmtUSD(estimatedFederalSavings) }}
                    </div>
                    <p class="mt-2 text-xs text-slate-500 dark:text-slate-400 tabular-nums">
                        Based on {{ fmtUSD(allowedDeduction) }} deductible tips × {{ marginalRate }}% federal bracket
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-200 dark:border-slate-800 p-5 space-y-3">
                    <h3 class="font-bold text-slate-900 dark:text-white text-sm">Deduction Breakdown (2025–2028 Rules)</h3>
                    <dl class="space-y-2.5 text-sm">
                        <div class="flex items-center justify-between gap-2">
                            <dt class="text-slate-600 dark:text-slate-400">Qualified Reported Tips</dt>
                            <dd class="font-semibold text-slate-900 dark:text-white tabular-nums">{{ fmtUSD(rawTips) }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <dt class="text-slate-600 dark:text-slate-400">Annual Return Cap</dt>
                            <dd class="font-semibold text-slate-900 dark:text-white tabular-nums">{{ fmtUSD(maxCap) }}</dd>
                        </div>
                        <div v-if="workerType === 'self-employed'" class="flex items-center justify-between gap-2">
                            <dt class="text-slate-600 dark:text-slate-400">Net Business Income Limit</dt>
                            <dd class="font-semibold text-slate-900 dark:text-white tabular-nums">{{ fmtUSD(netBusinessIncome) }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <dt class="text-slate-600 dark:text-slate-400">MAGI Phaseout Reduction</dt>
                            <dd class="font-semibold text-amber-600 dark:text-amber-400 tabular-nums">−{{ fmtUSD(phaseoutReduction) }}</dd>
                        </div>
                        <div class="pt-2 border-t border-slate-200 dark:border-slate-800 flex items-center justify-between gap-2">
                            <dt class="font-bold text-slate-900 dark:text-white">Allowed Federal Deduction</dt>
                            <dd class="font-extrabold text-brand-600 dark:text-brand-400 tabular-nums">{{ fmtUSD(allowedDeduction) }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <dt class="text-slate-600 dark:text-slate-400">Tips Still Subject to Federal Tax</dt>
                            <dd class="font-semibold text-slate-900 dark:text-white tabular-nums">{{ fmtUSD(nonDeductibleTips) }}</dd>
                        </div>
                    </dl>
                </div>

                <div class="rounded-xl bg-amber-50 dark:bg-amber-950/30 border border-amber-200 dark:border-amber-800/50 p-4 text-xs sm:text-sm text-amber-900 dark:text-amber-200 space-y-1.5">
                    <p class="font-semibold">Important: Federal Income Tax Only</p>
                    <p>
                        Social Security &amp; Medicare taxes still apply on all {{ fmtUSD(rawTips) }} of tips
                        (approx. <strong>{{ fmtUSD(ficaTaxStillOwed) }}</strong> in
                        {{ workerType === 'self-employed' ? 'self-employment tax' : 'employee FICA at 7.65%' }}).
                        State and local income taxes may also still apply.
                    </p>
                </div>

                <div
                    v-if="!isEligibleStatus"
                    class="rounded-xl bg-rose-50 dark:bg-rose-950/30 border border-rose-200 dark:border-rose-800/50 p-4 text-xs sm:text-sm text-rose-900 dark:text-rose-200"
                >
                    <p class="font-semibold">Not Eligible Under Married Filing Separately</p>
                    <p class="mt-1">Married taxpayers must file a joint return to claim the qualified tips deduction.</p>
                </div>
            </div>
        </div>
    </CalculatorLayout>
</template>
