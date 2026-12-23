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

const jurisdiction = ref(props.region === 'UK' ? 'UK' : 'US');
const annualRevenue = ref(props.region === 'UK' ? 80000 : 120000);
const annualExpenses = ref(props.region === 'UK' ? 10000 : 20000);

const usState = ref('CA');
const usFilingStatus = ref('single');

const ukTaxYear = ref('2026/27');

const switchJurisdiction = (jur) => {
    jurisdiction.value = jur;
    if (jur === 'UK') {
        setCurrency('GBP');
        annualRevenue.value = 80000;
        annualExpenses.value = 10000;
    } else {
        setCurrency('USD');
        annualRevenue.value = 120000;
        annualExpenses.value = 20000;
    }
};

const reset = () => switchJurisdiction(jurisdiction.value);

const netProfit = computed(() => Math.max(0, safeNum(annualRevenue.value) - safeNum(annualExpenses.value)));

// US Tax Calculation (2024/2025 brackets for single filer)
const usFederalTax = computed(() => {
    const income = netProfit.value;
    if (income <= 0) return 0;
    const brackets = [
        { limit: 11600, rate: 0.10 },
        { limit: 47150, rate: 0.12 },
        { limit: 100525, rate: 0.22 },
        { limit: 191950, rate: 0.24 },
        { limit: 243725, rate: 0.32 },
        { limit: 609350, rate: 0.35 },
        { limit: Infinity, rate: 0.37 },
    ];
    let tax = 0;
    let prevLimit = 0;
    for (const b of brackets) {
        const taxable = Math.min(income, b.limit) - prevLimit;
        if (taxable <= 0) break;
        tax += taxable * b.rate;
        prevLimit = b.limit;
    }
    return tax;
});

const usStateTax = computed(() => {
    const income = netProfit.value;
    if (income <= 0) return 0;
    const stateRates = {
        CA: 0.093, NY: 0.0685, TX: 0, FL: 0, WA: 0, IL: 0.0495, PA: 0.0307,
        OH: 0.0399, GA: 0.0575, NC: 0.0475, NJ: 0.0637, VA: 0.0575, MA: 0.05,
        CO: 0.044, AZ: 0.025, MI: 0.0425, IN: 0.0323, TN: 0, WI: 0.0765,
        MN: 0.0985, OR: 0.099, CT: 0.0699, MD: 0.0575, MO: 0.0495, Other: 0.05,
    };
    const rate = stateRates[usState.value] ?? stateRates.Other;
    return income * rate;
});

const usSelfEmploymentTax = computed(() => {
    const profit = netProfit.value;
    if (profit <= 0) return 0;
    const netEarnings = profit * 0.9235;
    if (netEarnings < 400) return 0;
    const ssWageBase = 168600;
    const ssTax = Math.min(netEarnings, ssWageBase) * 0.124;
    const medicareTax = netEarnings * 0.029;
    const additionalMedicare = usFilingStatus.value === 'single' && netEarnings > 200000
        ? (netEarnings - 200000) * 0.009
        : usFilingStatus.value === 'married' && netEarnings > 250000
            ? (netEarnings - 250000) * 0.009
            : 0;
    return ssTax + medicareTax + additionalMedicare;
});

const usTotalTax = computed(() => usFederalTax.value + usStateTax.value + usSelfEmploymentTax.value);
const usEffectiveRate = computed(() => netProfit.value > 0 ? (usTotalTax.value / netProfit.value) * 100 : 0);
const usQuarterlyPayment = computed(() => usTotalTax.value / 4);

// UK Tax Calculation (2026/27 rates)
const ukPersonalAllowance = computed(() => {
    const profit = netProfit.value;
    if (profit <= 100000) return 12570;
    const reduction = Math.min(12570, Math.floor((profit - 100000) / 2));
    return Math.max(0, 12570 - reduction);
});

const ukTaxableProfit = computed(() => Math.max(0, netProfit.value - ukPersonalAllowance.value));

const ukIncomeTax = computed(() => {
    const taxable = ukTaxableProfit.value;
    if (taxable <= 0) return 0;
    let tax = 0;
    const basicLimit = 37700;
    const higherLimit = 125140;
    if (taxable <= basicLimit) {
        tax = taxable * 0.20;
    } else if (taxable <= higherLimit) {
        tax = basicLimit * 0.20 + (taxable - basicLimit) * 0.40;
    } else {
        tax = basicLimit * 0.20 + (higherLimit - basicLimit) * 0.40 + (taxable - higherLimit) * 0.45;
    }
    return tax;
});

const ukClass4NICs = computed(() => {
    const profit = netProfit.value;
    if (profit <= 12570) return 0;
    let nics = 0;
    if (profit > 12570) {
        const upper = Math.min(profit, 50270);
        nics += (upper - 12570) * 0.06;
    }
    if (profit > 50270) {
        nics += (profit - 50270) * 0.02;
    }
    return nics;
});

const ukClass2NICs = computed(() => {
    return netProfit.value > 12570 ? 3.45 * 52 : 0;
});

const ukTotalTax = computed(() => ukIncomeTax.value + ukClass4NICs.value + ukClass2NICs.value);
const ukEffectiveRate = computed(() => netProfit.value > 0 ? (ukTotalTax.value / netProfit.value) * 100 : 0);

const copyText = computed(() => {
    if (jurisdiction.value === 'US') {
        return [
            'US Freelance Tax Estimate (2024/25)',
            `Annual Revenue: ${fmtCurrency(annualRevenue.value, 0)}`,
            `Annual Expenses: ${fmtCurrency(annualExpenses.value, 0)}`,
            `Net Profit: ${fmtCurrency(netProfit.value, 0)}`,
            `Federal Income Tax: ${fmtCurrency(usFederalTax.value, 0)}`,
            `State Tax (${usState.value}): ${fmtCurrency(usStateTax.value, 0)}`,
            `Self-Employment Tax: ${fmtCurrency(usSelfEmploymentTax.value, 0)}`,
            `Total Tax Liability: ${fmtCurrency(usTotalTax.value, 0)}`,
            `Effective Tax Rate: ${usEffectiveRate.value.toFixed(1)}%`,
            `Quarterly Estimated Payment: ${fmtCurrency(usQuarterlyPayment.value, 0)}`,
        ].join('\n');
    } else {
        return [
            'UK Self-Employed Tax Estimate (2026/27)',
            `Annual Revenue: ${fmtCurrency(annualRevenue.value, 0)}`,
            `Annual Expenses: ${fmtCurrency(annualExpenses.value, 0)}`,
            `Net Profit: ${fmtCurrency(netProfit.value, 0)}`,
            `Personal Allowance: ${fmtCurrency(ukPersonalAllowance.value, 0)}`,
            `Taxable Profit: ${fmtCurrency(ukTaxableProfit.value, 0)}`,
            `Income Tax: ${fmtCurrency(ukIncomeTax.value, 0)}`,
            `Class 4 NICs: ${fmtCurrency(ukClass4NICs.value, 0)}`,
            `Class 2 NICs: ${fmtCurrency(ukClass2NICs.value, 0)}`,
            `Total Tax & NICs: ${fmtCurrency(ukTotalTax.value, 0)}`,
            `Effective Rate: ${ukEffectiveRate.value.toFixed(1)}%`,
        ].join('\n');
    }
});

// Result Summary for prominent display
const resultSummary = computed(() => {
    const isUS = jurisdiction.value === 'US';
    const totalTax = isUS ? usTotalTax.value : ukTotalTax.value;
    const effectiveRate = isUS ? usEffectiveRate.value : ukEffectiveRate.value;
    const breakdown = isUS
        ? [
            { label: 'Federal Tax', value: fmtCurrency(usFederalTax.value, 0) },
            { label: 'State Tax', value: fmtCurrency(usStateTax.value, 0) },
            { label: 'SE Tax', value: fmtCurrency(usSelfEmploymentTax.value, 0), color: 'text-amber-600 dark:text-amber-400' },
            { label: 'Quarterly', value: fmtCurrency(usQuarterlyPayment.value, 0), color: 'text-emerald-600 dark:text-emerald-400' },
        ]
        : [
            { label: 'Income Tax', value: fmtCurrency(ukIncomeTax.value, 0) },
            { label: 'Class 4 NICs', value: fmtCurrency(ukClass4NICs.value, 0) },
            { label: 'Class 2 NICs', value: fmtCurrency(ukClass2NICs.value, 0), color: 'text-amber-600 dark:text-amber-400' },
            { label: 'Allowance', value: fmtCurrency(ukPersonalAllowance.value, 0), color: 'text-emerald-600 dark:text-emerald-400' },
        ];

    return {
        title: isUS ? 'Total Tax Liability (US 1099)' : 'Total Tax & NICs (UK Sole Trader)',
        value: fmtCurrency(totalTax),
        label: `Net Profit: ${fmtCurrency(netProfit.value)}`,
        subValue: `${effectiveRate.toFixed(1)}%`,
        subLabel: 'Effective Tax Rate',
        breakdown,
        variant: 'warning',
        icon: 'alert',
    };
});
</script>

<template>
    <CalculatorLayout :calculator="calculator" :related="related" :seo="seo" :region="region" :result-summary="resultSummary" :show-result-summary="true">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <div class="inline-flex rounded-xl bg-slate-100 dark:bg-slate-800 p-1">
                <button
                    type="button"
                    @click="switchJurisdiction('US')"
                    :class="[
                        'rounded-lg px-3 sm:px-4 py-1.5 text-sm font-semibold transition cursor-pointer',
                        jurisdiction === 'US'
                            ? 'bg-white dark:bg-slate-900 text-slate-900 dark:text-white shadow-xs'
                            : 'text-slate-500 dark:text-slate-400',
                    ]"
                >
                    🇺🇸 US 1099
                </button>
                <button
                    type="button"
                    @click="switchJurisdiction('UK')"
                    :class="[
                        'rounded-lg px-3 sm:px-4 py-1.5 text-sm font-semibold transition cursor-pointer',
                        jurisdiction === 'UK'
                            ? 'bg-white dark:bg-slate-900 text-slate-900 dark:text-white shadow-xs'
                            : 'text-slate-500 dark:text-slate-400',
                    ]"
                >
                    🇬🇧 UK Sole Trader
                </button>
            </div>
            <span class="text-xs text-slate-500 dark:text-slate-400">
                Active currency: <strong>{{ activeCurrency.label }}</strong>
            </span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 sm:gap-8">
            <div class="space-y-5">
                <NumberInput
                    v-model="annualRevenue"
                    label="Annual Gross Revenue"
                    :prefix="activeCurrency.symbol"
                    :min="0"
                    :max="10000000"
                    :slider-max="200000"
                    :step="1000"
                    show-slider
                    hint="Total client billings before expenses"
                    tooltip="Enter your total annual revenue from all freelance/self-employed work before deducting any business expenses."
                />

                <NumberInput
                    v-model="annualExpenses"
                    label="Annual Business Expenses"
                    :prefix="activeCurrency.symbol"
                    :min="0"
                    :max="10000000"
                    :slider-max="100000"
                    :step="500"
                    show-slider
                    hint="Software, home office, travel, equipment, etc."
                    tooltip="Deductible business expenses: software subscriptions, home office costs, professional services, equipment, travel, marketing, insurance, etc."
                />

                <div v-if="jurisdiction === 'US'" class="pt-3 border-t border-slate-200 dark:border-slate-800 space-y-4">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">US Tax Options</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <label class="text-sm font-medium text-slate-700 dark:text-slate-300">State
                            <select v-model="usState" class="mt-1 w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3.5 py-2.5 text-sm font-semibold focus:border-brand-500 focus:outline-none h-11">
                                <option value="CA">California (9.3%)</option>
                                <option value="NY">New York (6.85%)</option>
                                <option value="TX">Texas (0%)</option>
                                <option value="FL">Florida (0%)</option>
                                <option value="WA">Washington (0%)</option>
                                <option value="IL">Illinois (4.95%)</option>
                                <option value="PA">Pennsylvania (3.07%)</option>
                                <option value="Other">Other / Average (5%)</option>
                            </select>
                        </label>
                        <label class="text-sm font-medium text-slate-700 dark:text-slate-300">Filing Status
                            <select v-model="usFilingStatus" class="mt-1 w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3.5 py-2.5 text-sm font-semibold focus:border-brand-500 focus:outline-none h-11">
                                <option value="single">Single</option>
                                <option value="married">Married Filing Jointly</option>
                                <option value="head">Head of Household</option>
                            </select>
                        </label>
                    </div>
                </div>

                <div v-if="jurisdiction === 'UK'" class="pt-3 border-t border-slate-200 dark:border-slate-800 space-y-4">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">UK Tax Year</p>
                    <label class="text-sm font-medium text-slate-700 dark:text-slate-300">Tax Year
                        <select v-model="ukTaxYear" class="mt-1 w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3.5 py-2.5 text-sm font-semibold focus:border-brand-500 focus:outline-none h-11">
                            <option value="2026/27">2026/27 (Current)</option>
                            <option value="2025/26">2025/26</option>
                            <option value="2024/25">2024/25</option>
                        </select>
                    </label>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Rates reflect 2026/27: Personal Allowance £12,570, Basic 20% to £50,270, Higher 40% to £125,140, Additional 45%. Class 4 NICs: 6% (£12,570–£50,270), 2% above. Class 2: £3.45/week if profits > £12,570.</p>
                </div>

                <CopyResetBar :copy-text="copyText" @reset="reset" />
            </div>

            <div class="space-y-6">
                <!-- Results now shown in ResultSummary card above SEO content -->
                <div class="rounded-2xl border border-slate-200 dark:border-slate-800 p-5 space-y-4">
                    <h3 class="font-bold text-slate-900 dark:text-white">Breakdown</h3>
                    <div v-if="jurisdiction === 'US'" class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
                        <div class="rounded-lg bg-slate-50 dark:bg-slate-800/50 p-3">
                            <div class="text-xs text-slate-500 dark:text-slate-400">Federal Income Tax</div>
                            <div class="font-bold text-slate-900 dark:text-white tabular-nums">{{ fmtCurrency(usFederalTax, 0) }}</div>
                        </div>
                        <div class="rounded-lg bg-slate-50 dark:bg-slate-800/50 p-3">
                            <div class="text-xs text-slate-500 dark:text-slate-400">State Tax ({{ usState }})</div>
                            <div class="font-bold text-slate-900 dark:text-white tabular-nums">{{ fmtCurrency(usStateTax, 0) }}</div>
                        </div>
                        <div class="rounded-lg bg-amber-50 dark:bg-amber-900/30 p-3">
                            <div class="text-xs text-slate-500 dark:text-slate-400">Self-Employment Tax (15.3%)</div>
                            <div class="font-bold text-amber-700 dark:text-amber-400 tabular-nums">{{ fmtCurrency(usSelfEmploymentTax, 0) }}</div>
                        </div>
                        <div class="rounded-lg bg-emerald-50 dark:bg-emerald-900/30 p-3 sm:col-span-2">
                            <div class="text-xs text-slate-500 dark:text-slate-400">Quarterly Estimated Payment</div>
                            <div class="font-bold text-emerald-700 dark:text-emerald-400 tabular-nums">{{ fmtCurrency(usQuarterlyPayment, 0) }}</div>
                        </div>
                    </div>
                    <div v-else class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm">
                        <div class="rounded-lg bg-slate-50 dark:bg-slate-800/50 p-3">
                            <div class="text-xs text-slate-500 dark:text-slate-400">Income Tax</div>
                            <div class="font-bold text-slate-900 dark:text-white tabular-nums">{{ fmtCurrency(ukIncomeTax, 0) }}</div>
                        </div>
                        <div class="rounded-lg bg-slate-50 dark:bg-slate-800/50 p-3">
                            <div class="text-xs text-slate-500 dark:text-slate-400">Class 4 NICs</div>
                            <div class="font-bold text-slate-900 dark:text-white tabular-nums">{{ fmtCurrency(ukClass4NICs, 0) }}</div>
                        </div>
                        <div class="rounded-lg bg-amber-50 dark:bg-amber-900/30 p-3">
                            <div class="text-xs text-slate-500 dark:text-slate-400">Class 2 NICs (£3.45/week)</div>
                            <div class="font-bold text-amber-700 dark:text-amber-400 tabular-nums">{{ fmtCurrency(ukClass2NICs, 0) }}</div>
                        </div>
                        <div class="rounded-lg bg-emerald-50 dark:bg-emerald-900/30 p-3">
                            <div class="text-xs text-slate-500 dark:text-slate-400">Personal Allowance Used</div>
                            <div class="font-bold text-emerald-700 dark:text-emerald-400 tabular-nums">{{ fmtCurrency(ukPersonalAllowance, 0) }}</div>
                        </div>
                    </div>
                </div>

                <div class="rounded-xl bg-amber-50 dark:bg-amber-950/30 border border-amber-200 dark:border-amber-800/50 p-4 text-sm text-amber-800 dark:text-amber-300">
                    <p class="font-semibold">⚠️ Disclaimer: Estimates only.</p>
                    <p class="mt-1">This calculator uses simplified 2024/25 US federal brackets and 2026/27 UK rates. It does not account for all deductions, credits, AMT, Scottish tax bands, student loan repayments, or pension contributions. Consult a qualified tax professional for filing.</p>
                </div>
            </div>
        </div>
    </CalculatorLayout>
</template>