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

const purchasePrice = ref(600000);
const buyerType = ref('homeMover'); // 'homeMover' | 'firstTimeBuyer' | 'additionalProperty'
const nonUkResident = ref(false);

const reset = () => {
    purchasePrice.value = 600000;
    buyerType.value = 'homeMover';
    nonUkResident.value = false;
};

const setCurrencyGBP = () => setCurrency('GBP');

// Standard residential SDLT bands (2026 rates)
const standardBands = [
    { lower: 0, upper: 250000, rate: 0.00 },
    { lower: 250000, upper: 925000, rate: 0.05 },
    { lower: 925000, upper: 1500000, rate: 0.10 },
    { lower: 1500000, upper: Infinity, rate: 0.12 },
];

// First-time buyer bands
const ftbBands = [
    { lower: 0, upper: 425000, rate: 0.00 },
    { lower: 425000, upper: 625000, rate: 0.05 },
];

const getBands = computed(() => {
    if (buyerType.value === 'firstTimeBuyer') return ftbBands;
    return standardBands;
});

const bandBreakdown = computed(() => {
    const price = safeNum(purchasePrice.value);
    const bands = getBands.value;
    const breakdown = [];
    let remaining = price;

    for (const band of bands) {
        if (remaining <= 0) break;
        const bandUpper = band.upper === Infinity ? price : band.upper;
        const taxableInBand = Math.min(remaining, bandUpper - band.lower);
        if (taxableInBand <= 0) continue;
        const tax = taxableInBand * band.rate;
        breakdown.push({
            label: band.upper === Infinity
                ? `Over ${fmtCurrency(band.lower, 0)}`
                : `${fmtCurrency(band.lower, 0)} – ${fmtCurrency(band.upper, 0)}`,
            rate: `${(band.rate * 100).toFixed(0)}%`,
            taxable: taxableInBand,
            tax,
        });
        remaining -= taxableInBand;
    }

    // For first-time buyers above £625k, revert to standard bands on the excess
    if (buyerType.value === 'firstTimeBuyer' && price > 625000) {
        let excess = price - 625000;
        for (const band of standardBands) {
            if (excess <= 0) break;
            const bandUpper = band.upper === Infinity ? price : band.upper;
            const bandStart = Math.max(band.lower, 625000);
            const taxableInBand = Math.min(excess, bandUpper - bandStart);
            if (taxableInBand <= 0) continue;
            const tax = taxableInBand * band.rate;
            breakdown.push({
                label: band.upper === Infinity
                    ? `Over ${fmtCurrency(bandStart, 0)} (FTB revert)`
                    : `${fmtCurrency(bandStart, 0)} – ${fmtCurrency(bandUpper, 0)} (FTB revert)`,
                rate: `${(band.rate * 100).toFixed(0)}%`,
                taxable: taxableInBand,
                tax,
            });
            excess -= taxableInBand;
        }
    }

    return breakdown;
});

const standardSdlt = computed(() => bandBreakdown.value.reduce((sum, b) => sum + b.tax, 0));

const additionalPropertySurcharge = computed(() => {
    if (buyerType.value !== 'additionalProperty') return 0;
    return safeNum(purchasePrice.value) * 0.03;
});

const nonResidentSurcharge = computed(() => {
    if (!nonUkResident.value) return 0;
    return safeNum(purchasePrice.value) * 0.02;
});

const totalSdlt = computed(() => standardSdlt.value + additionalPropertySurcharge.value + nonResidentSurcharge.value);

const effectiveRate = computed(() => {
    const price = safeNum(purchasePrice.value);
    return price > 0 ? (totalSdlt.value / price) * 100 : 0;
});

const copyText = computed(() => [
    'UK Stamp Duty Land Tax (SDLT) Calculation',
    `Purchase Price: ${fmtCurrency(purchasePrice.value, 0)}`,
    `Buyer Type: ${buyerType.value === 'homeMover' ? 'Home Mover (Standard)' : buyerType.value === 'firstTimeBuyer' ? 'First-Time Buyer' : 'Additional Property (Buy-to-Let/Second Home)'}`,
    `Non-UK Resident: ${nonUkResident.value ? 'Yes (+2%)' : 'No'}`,
    `---`,
    `Standard SDLT: ${fmtCurrency(standardSdlt.value, 0)}`,
    ...(additionalPropertySurcharge.value > 0 ? [`Additional Property Surcharge (3%): ${fmtCurrency(additionalPropertySurcharge.value, 0)}`] : []),
    ...(nonResidentSurcharge.value > 0 ? [`Non-Resident Surcharge (2%): ${fmtCurrency(nonResidentSurcharge.value, 0)}`] : []),
    `Total SDLT Payable: ${fmtCurrency(totalSdlt.value, 0)}`,
    `Effective Rate: ${effectiveRate.value.toFixed(2)}%`,
].join('\n'));
</script>

<template>
    <CalculatorLayout :calculator="calculator" :related="related" :seo="seo" :region="region">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <div class="inline-flex rounded-xl bg-slate-100 dark:bg-slate-800 p-1 w-full sm:w-auto">
                <button
                    type="button"
                    @click="buyerType = 'homeMover'"
                    :class="[
                        'rounded-lg px-3 sm:px-4 py-1.5 text-sm font-semibold transition cursor-pointer flex-1 sm:flex-initial text-center min-h-[44px]',
                        buyerType === 'homeMover'
                            ? 'bg-white dark:bg-slate-900 text-slate-900 dark:text-white shadow-xs'
                            : 'text-slate-500 dark:text-slate-400',
                    ]"
                >
                    Home Mover
                </button>
                <button
                    type="button"
                    @click="buyerType = 'firstTimeBuyer'"
                    :class="[
                        'rounded-lg px-3 sm:px-4 py-1.5 text-sm font-semibold transition cursor-pointer flex-1 sm:flex-initial text-center min-h-[44px]',
                        buyerType === 'firstTimeBuyer'
                            ? 'bg-white dark:bg-slate-900 text-slate-900 dark:text-white shadow-xs'
                            : 'text-slate-500 dark:text-slate-400',
                    ]"
                >
                    First-Time Buyer
                </button>
                <button
                    type="button"
                    @click="buyerType = 'additionalProperty'"
                    :class="[
                        'rounded-lg px-3 sm:px-4 py-1.5 text-sm font-semibold transition cursor-pointer flex-1 sm:flex-initial text-center min-h-[44px]',
                        buyerType === 'additionalProperty'
                            ? 'bg-white dark:bg-slate-900 text-slate-900 dark:text-white shadow-xs'
                            : 'text-slate-500 dark:text-slate-400',
                    ]"
                >
                    Additional Property
                </button>
            </div>
            <label class="flex items-center gap-2 text-sm cursor-pointer min-h-[44px]">
                <input
                    type="checkbox"
                    v-model="nonUkResident"
                    class="rounded border-slate-300 text-brand-600 focus:ring-brand-500 h-4 w-4"
                />
                <span class="text-slate-700 dark:text-slate-300">Non-UK Resident (+2%)</span>
            </label>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 sm:gap-8">
            <div class="space-y-5">
                <NumberInput
                    v-model="purchasePrice"
                    label="Property Purchase Price"
                    :prefix="activeCurrency.symbol"
                    :min="0"
                    :max="50000000"
                    :slider-max="2000000"
                    :step="5000"
                    show-slider
                />

                <div class="pt-3 border-t border-slate-200 dark:border-slate-800 space-y-3">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">Quick Presets</p>
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                        <button
                            v-for="p in [250000, 425000, 600000, 925000, 1500000, 2000000]"
                            :key="p"
                            type="button"
                            @click="purchasePrice = p"
                            class="rounded-lg border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 px-3 py-2.5 text-sm font-medium text-slate-700 dark:text-slate-300 hover:border-brand-500 hover:bg-brand-50 dark:hover:bg-brand-900/20 transition min-h-[44px]"
                        >
                            {{ fmtCurrency(p, 0) }}
                        </button>
                    </div>
                </div>

                <CopyResetBar :copy-text="copyText" @reset="reset" />
            </div>

            <div class="space-y-6">
                <div class="rounded-2xl bg-slate-50 dark:bg-slate-950/60 border border-slate-200 dark:border-slate-800 p-5">
                    <div class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                        Total SDLT Payable
                    </div>
                    <div class="mt-1 text-2xl sm:text-3xl md:text-4xl font-extrabold tracking-tight text-brand-600 dark:text-brand-400 tabular-nums">
                        {{ fmtCurrency(totalSdlt) }}
                    </div>
                    <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">
                        Effective Rate: <strong>{{ effectiveRate.toFixed(2) }}%</strong>
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-200 dark:border-slate-800 p-5 space-y-4">
                    <h3 class="font-bold text-slate-900 dark:text-white">Band-by-Band Breakdown</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[500px] text-sm text-left tabular-nums">
                            <thead class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                                <tr>
                                    <th class="pb-2 px-2">Band</th>
                                    <th class="pb-2 px-2 text-right">Rate</th>
                                    <th class="pb-2 px-2 text-right">Taxable Amount</th>
                                    <th class="pb-2 px-2 text-right">Tax</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                                <tr v-for="(band, idx) in bandBreakdown" :key="idx" class="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                                    <td class="py-2 px-2 font-medium">{{ band.label }}</td>
                                    <td class="py-2 px-2 text-right">{{ band.rate }}</td>
                                    <td class="py-2 px-2 text-right">{{ fmtCurrency(band.taxable, 0) }}</td>
                                    <td class="py-2 px-2 text-right font-bold text-brand-600 dark:text-brand-400">{{ fmtCurrency(band.tax, 0) }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="pt-3 border-t border-slate-200 dark:border-slate-800 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                        <div>
                            <div class="text-xs text-slate-500 dark:text-slate-400">Standard SDLT</div>
                            <div class="font-bold text-slate-900 dark:text-white tabular-nums">{{ fmtCurrency(standardSdlt, 0) }}</div>
                        </div>
                        <div v-if="additionalPropertySurcharge > 0">
                            <div class="text-xs text-slate-500 dark:text-slate-400">Additional Property Surcharge (3%)</div>
                            <div class="font-bold text-amber-600 dark:text-amber-400 tabular-nums">{{ fmtCurrency(additionalPropertySurcharge, 0) }}</div>
                        </div>
                        <div v-if="nonResidentSurcharge > 0">
                            <div class="text-xs text-slate-500 dark:text-slate-400">Non-Resident Surcharge (2%)</div>
                            <div class="font-bold text-amber-600 dark:text-amber-400 tabular-nums">{{ fmtCurrency(nonResidentSurcharge, 0) }}</div>
                        </div>
                        <div class="sm:col-span-2 pt-2 border-t border-slate-200 dark:border-slate-800">
                            <div class="text-xs text-slate-500 dark:text-slate-400">Total Payable</div>
                            <div class="text-lg font-extrabold text-brand-600 dark:text-brand-400 tabular-nums">{{ fmtCurrency(totalSdlt, 0) }}</div>
                        </div>
                    </div>
                </div>

                <div class="rounded-xl bg-amber-50 dark:bg-amber-950/30 border border-amber-200 dark:border-amber-800/50 p-4 text-sm text-amber-800 dark:text-amber-300">
                    <p class="font-semibold">⚠️ Disclaimer: Estimates only.</p>
                    <p class="mt-1">This calculator covers England & Northern Ireland SDLT only. Scotland uses LBTT and Wales uses LTT with different rates. First-time buyer relief requires all purchasers to have never owned property worldwide. The 3% additional property surcharge applies if you own another residential property anywhere. Non-resident status is based on the 183-day test. Always verify with a conveyancer before completing a purchase.</p>
                </div>
            </div>
        </div>
    </CalculatorLayout>
</template>