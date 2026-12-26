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

const inputMode = ref('hours'); // hours | total_pay | w2_premium
const filingStatus = ref('single'); // single | married | mfs
const hourlyRate = ref(30);
const otHoursPerWeek = ref(8);
const weeksPerYear = ref(50);
const totalOtPay15x = ref(18000);
const w2PremiumDirect = ref(6000);
const magi = ref(78000);
const marginalRate = ref(22);

const brackets = [10, 12, 22, 24, 32, 35, 37];

const routePrefix = computed(() => (props.region === 'UK' ? '/uk' : ''));

const reset = () => {
    inputMode.value = 'hours';
    filingStatus.value = 'single';
    hourlyRate.value = 30;
    otHoursPerWeek.value = 8;
    weeksPerYear.value = 50;
    totalOtPay15x.value = 18000;
    w2PremiumDirect.value = 6000;
    magi.value = 78000;
    marginalRate.value = 22;
};

const isEligibleStatus = computed(() => filingStatus.value !== 'mfs');

const maxCap = computed(() => {
    if (!isEligibleStatus.value) return 0;
    return filingStatus.value === 'married' ? 25000 : 12500;
});

const phaseoutThreshold = computed(() => (filingStatus.value === 'married' ? 300000 : 150000));
const fullyPhasedOutAt = computed(() => (filingStatus.value === 'married' ? 550000 : 275000));

const annualOtHours = computed(() => safeNum(otHoursPerWeek.value, 0, 0, 120) * safeNum(weeksPerYear.value, 0, 0, 52));

const totalOvertimePay = computed(() => {
    if (inputMode.value === 'hours') {
        return safeNum(hourlyRate.value, 0, 0) * 1.5 * annualOtHours.value;
    }
    if (inputMode.value === 'total_pay') {
        return safeNum(totalOtPay15x.value, 0, 0);
    }
    return safeNum(w2PremiumDirect.value, 0, 0) * 3;
});

const qualifiedPremium = computed(() => {
    if (inputMode.value === 'hours') {
        return safeNum(hourlyRate.value, 0, 0) * 0.5 * annualOtHours.value;
    }
    if (inputMode.value === 'total_pay') {
        return safeNum(totalOtPay15x.value, 0, 0) / 3;
    }
    return safeNum(w2PremiumDirect.value, 0, 0);
});

const regularBasePortion = computed(() => Math.max(0, totalOvertimePay.value - qualifiedPremium.value));

const phaseoutReduction = computed(() => {
    if (!isEligibleStatus.value) return 0;
    const excess = Math.max(0, safeNum(magi.value, 0, 0) - phaseoutThreshold.value);
    if (excess <= 0) return 0;
    return Math.ceil(excess / 1000) * 100;
});

const cappedPremium = computed(() => Math.min(qualifiedPremium.value, maxCap.value));

const allowedDeduction = computed(() => {
    if (!isEligibleStatus.value) return 0;
    return Math.max(0, cappedPremium.value - phaseoutReduction.value);
});

const estimatedFederalSavings = computed(() => allowedDeduction.value * (safeNum(marginalRate.value, 22, 0, 37) / 100));

const ficaStillOwed = computed(() => totalOvertimePay.value * 0.0765);

const statusLabel = computed(() => {
    if (filingStatus.value === 'married') return 'Married Filing Jointly';
    if (filingStatus.value === 'mfs') return 'Married Filing Separately (Ineligible)';
    return 'Single / Head of Household';
});

const copyText = computed(() =>
    [
        'No Tax on Overtime Calculator Summary (2025–2028 US Federal Deduction)',
        `Filing Status: ${statusLabel.value}`,
        `Total 1.5x Overtime Pay: ${fmtUSD(totalOvertimePay.value)}`,
        `Regular Base Pay Portion (Still Taxed): ${fmtUSD(regularBasePortion.value)}`,
        `Qualified FLSA 0.5x Premium: ${fmtUSD(qualifiedPremium.value)}`,
        `MAGI: ${fmtUSD(magi.value)} (Phaseout starts at ${fmtUSD(phaseoutThreshold.value)})`,
        `Phaseout Reduction: ${fmtUSD(phaseoutReduction.value)}`,
        `Allowed Federal Deduction: ${fmtUSD(allowedDeduction.value)} (Max ${fmtUSD(maxCap.value)})`,
        `Marginal Federal Tax Rate: ${marginalRate.value}%`,
        `Estimated Federal Tax Savings: ${fmtUSD(estimatedFederalSavings.value)}`,
        `Est. Employee FICA Still Owed (7.65%): ${fmtUSD(ficaStillOwed.value)}`,
    ].join('\n')
);

const resultSummary = computed(() => ({
    title: 'Estimated Federal Tax Savings',
    value: fmtUSD(estimatedFederalSavings.value),
    label: isEligibleStatus.value
        ? `Allowed deduction: ${fmtUSD(allowedDeduction.value)} (0.5× FLSA premium only)`
        : 'Married Filing Separately is ineligible for this deduction',
    subValue: fmtUSD(allowedDeduction.value),
    subLabel: 'Deductible OT Premium',
    breakdown: [
        { label: 'Total 1.5× OT', value: fmtUSD(totalOvertimePay.value) },
        { label: 'Max Cap', value: fmtUSD(maxCap.value) },
        { label: 'Phaseout Cut', value: fmtUSD(phaseoutReduction.value), color: 'text-amber-600 dark:text-amber-400' },
        { label: 'FICA Still Owed', value: fmtUSD(ficaStillOwed.value), color: 'text-rose-600 dark:text-rose-400' },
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
        <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <div class="inline-flex flex-wrap rounded-xl bg-slate-100 dark:bg-slate-800 p-1 gap-1">
                <button
                    type="button"
                    @click="inputMode = 'hours'"
                    :class="[
                        'rounded-lg px-3 py-1.5 text-xs sm:text-sm font-semibold transition cursor-pointer',
                        inputMode === 'hours'
                            ? 'bg-white dark:bg-slate-900 text-slate-900 dark:text-white shadow-xs'
                            : 'text-slate-500 dark:text-slate-400',
                    ]"
                >
                    Hours &amp; Hourly Rate
                </button>
                <button
                    type="button"
                    @click="inputMode = 'total_pay'"
                    :class="[
                        'rounded-lg px-3 py-1.5 text-xs sm:text-sm font-semibold transition cursor-pointer',
                        inputMode === 'total_pay'
                            ? 'bg-white dark:bg-slate-900 text-slate-900 dark:text-white shadow-xs'
                            : 'text-slate-500 dark:text-slate-400',
                    ]"
                >
                    Total 1.5× OT Pay
                </button>
                <button
                    type="button"
                    @click="inputMode = 'w2_premium'"
                    :class="[
                        'rounded-lg px-3 py-1.5 text-xs sm:text-sm font-semibold transition cursor-pointer',
                        inputMode === 'w2_premium'
                            ? 'bg-white dark:bg-slate-900 text-slate-900 dark:text-white shadow-xs'
                            : 'text-slate-500 dark:text-slate-400',
                    ]"
                >
                    W-2 Premium Only
                </button>
            </div>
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
                        <option value="single">Single / Head of Household ($12,500 cap)</option>
                        <option value="married">Married Filing Jointly ($25,000 cap)</option>
                        <option value="mfs">Married Filing Separately (Ineligible — $0)</option>
                    </select>
                </div>

                <!-- Mode: Hours & Rate -->
                <template v-if="inputMode === 'hours'">
                    <NumberInput
                        v-model="hourlyRate"
                        label="Regular Hourly Rate"
                        prefix="$"
                        :min="0"
                        :max="500"
                        :slider-max="100"
                        :step="0.5"
                        show-slider
                        :hint="`1.5× overtime rate = ${fmtUSD(hourlyRate * 1.5, 2)}/hr · Deductible 0.5× premium = ${fmtUSD(hourlyRate * 0.5, 2)}/hr`"
                    />
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <NumberInput
                            v-model="otHoursPerWeek"
                            label="Overtime Hours / Week"
                            suffix="hrs"
                            :min="0"
                            :max="80"
                            :step="1"
                        />
                        <NumberInput
                            v-model="weeksPerYear"
                            label="Weeks Worked / Year"
                            suffix="wks"
                            :min="1"
                            :max="52"
                            :step="1"
                        />
                    </div>
                    <p class="text-xs text-slate-500 dark:text-slate-400 tabular-nums">
                        Total annual overtime hours: <strong>{{ annualOtHours }} hrs/year</strong>
                    </p>
                </template>

                <!-- Mode: Total 1.5x OT Pay -->
                <NumberInput
                    v-else-if="inputMode === 'total_pay'"
                    v-model="totalOtPay15x"
                    label="Total Annual 1.5× Overtime Pay"
                    prefix="$"
                    :min="0"
                    :max="200000"
                    :slider-max="60000"
                    :step="250"
                    show-slider
                    hint="We automatically extract the deductible 1/3 premium portion (the 'half' in time-and-a-half)."
                />

                <!-- Mode: W-2 Qualified Premium Direct -->
                <NumberInput
                    v-else
                    v-model="w2PremiumDirect"
                    label="Qualified Overtime Premium (from W-2)"
                    prefix="$"
                    :min="0"
                    :max="100000"
                    :slider-max="30000"
                    :step="100"
                    show-slider
                    hint="Enter the exact qualified overtime premium reported by your employer."
                />

                <NumberInput
                    v-model="magi"
                    label="Modified Adjusted Gross Income (MAGI)"
                    prefix="$"
                    :min="0"
                    :max="1000000"
                    :slider-max="400000"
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
                        Based on {{ fmtUSD(allowedDeduction) }} deductible OT premium × {{ marginalRate }}% federal bracket
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-200 dark:border-slate-800 p-5 space-y-3">
                    <h3 class="font-bold text-slate-900 dark:text-white text-sm">Overtime Pay &amp; Deduction Breakdown</h3>
                    <dl class="space-y-2.5 text-sm">
                        <div class="flex items-center justify-between gap-2">
                            <dt class="text-slate-600 dark:text-slate-400">Total 1.5× Overtime Pay</dt>
                            <dd class="font-semibold text-slate-900 dark:text-white tabular-nums">{{ fmtUSD(totalOvertimePay) }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <dt class="text-slate-600 dark:text-slate-400">Regular Base Portion (Still Taxed)</dt>
                            <dd class="font-semibold text-slate-900 dark:text-white tabular-nums">{{ fmtUSD(regularBasePortion) }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <dt class="text-slate-600 dark:text-slate-400">Qualified 0.5× FLSA Premium</dt>
                            <dd class="font-semibold text-slate-900 dark:text-white tabular-nums">{{ fmtUSD(qualifiedPremium) }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <dt class="text-slate-600 dark:text-slate-400">Annual Cap ({{ filingStatus === 'married' ? 'MFJ' : 'Single/HOH' }})</dt>
                            <dd class="font-semibold text-slate-900 dark:text-white tabular-nums">{{ fmtUSD(maxCap) }}</dd>
                        </div>
                        <div class="flex items-center justify-between gap-2">
                            <dt class="text-slate-600 dark:text-slate-400">MAGI Phaseout Reduction</dt>
                            <dd class="font-semibold text-amber-600 dark:text-amber-400 tabular-nums">−{{ fmtUSD(phaseoutReduction) }}</dd>
                        </div>
                        <div class="pt-2 border-t border-slate-200 dark:border-slate-800 flex items-center justify-between gap-2">
                            <dt class="font-bold text-slate-900 dark:text-white">Allowed Federal Deduction</dt>
                            <dd class="font-extrabold text-brand-600 dark:text-brand-400 tabular-nums">{{ fmtUSD(allowedDeduction) }}</dd>
                        </div>
                    </dl>
                </div>

                <div class="rounded-xl bg-amber-50 dark:bg-amber-950/30 border border-amber-200 dark:border-amber-800/50 p-4 text-xs sm:text-sm text-amber-900 dark:text-amber-200 space-y-1.5">
                    <p class="font-semibold">Important: Only the 0.5× Premium Qualifies</p>
                    <p>
                        Your regular hourly rate on overtime hours ({{ fmtUSD(regularBasePortion) }}) is still taxed normally.
                        Employee FICA (7.65%) still applies to all {{ fmtUSD(totalOvertimePay) }} of overtime pay
                        (approx. <strong>{{ fmtUSD(ficaStillOwed) }}</strong>), and state income taxes may still apply.
                    </p>
                </div>

                <div class="text-xs text-slate-500 dark:text-slate-400">
                    Need to convert your regular hourly wage to annual salary?
                    <Link
                        :href="`${routePrefix}/calculators/hourly-to-salary-calculator`"
                        class="font-semibold text-brand-600 dark:text-brand-400 hover:underline"
                    >
                        Hourly to Salary Calculator →
                    </Link>
                </div>

                <div
                    v-if="!isEligibleStatus"
                    class="rounded-xl bg-rose-50 dark:bg-rose-950/30 border border-rose-200 dark:border-rose-800/50 p-4 text-xs sm:text-sm text-rose-900 dark:text-rose-200"
                >
                    <p class="font-semibold">Not Eligible Under Married Filing Separately</p>
                    <p class="mt-1">Married taxpayers must file a joint return to claim the qualified overtime deduction.</p>
                </div>
            </div>
        </div>
    </CalculatorLayout>
</template>
