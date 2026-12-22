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

const { activeCurrency, fmtCurrency } = useLocale(props.region);

const originalPrice = ref(150);
const discountPct = ref(25);
const extraDiscountPct = ref(0);
const salesTaxPct = ref(props.region === 'UK' ? 0 : 8.25);

const discountPresets = [10, 15, 20, 25, 30, 50];

const reset = () => {
    originalPrice.value = 150;
    discountPct.value = 25;
    extraDiscountPct.value = 0;
    salesTaxPct.value = props.region === 'UK' ? 0 : 8.25;
};

const firstDiscountAmount = computed(() =>
    safeNum(originalPrice.value, 0, 0) * (safeNum(discountPct.value, 0, 0, 100) / 100)
);
const priceAfterFirst = computed(() => Math.max(0, safeNum(originalPrice.value, 0, 0) - firstDiscountAmount.value));
const extraDiscountAmount = computed(() =>
    priceAfterFirst.value * (safeNum(extraDiscountPct.value, 0, 0, 100) / 100)
);
const subtotalAfterDiscount = computed(() => Math.max(0, priceAfterFirst.value - extraDiscountAmount.value));
const totalSaved = computed(() => firstDiscountAmount.value + extraDiscountAmount.value);
const taxAmount = computed(() => subtotalAfterDiscount.value * (safeNum(salesTaxPct.value, 0, 0, 40) / 100));
const finalPrice = computed(() => subtotalAfterDiscount.value + taxAmount.value);

const effectiveDiscountPct = computed(() => {
    const orig = safeNum(originalPrice.value, 0, 0);
    return orig > 0 ? (totalSaved.value / orig) * 100 : 0;
});

const copyText = computed(() =>
    [
        `Discount & Sales Tax Summary`,
        `Original Price: ${fmtCurrency(originalPrice.value)}`,
        `Total Savings (${effectiveDiscountPct.value.toFixed(1)}% off): ${fmtCurrency(totalSaved.value)}`,
        `Sale Price (Before Tax): ${fmtCurrency(subtotalAfterDiscount.value)}`,
        `Sales Tax (${salesTaxPct.value}%): ${fmtCurrency(taxAmount.value)}`,
        `Final Total Price: ${fmtCurrency(finalPrice.value)}`,
    ].join('\n')
);
</script>

<template>
    <CalculatorLayout :calculator="calculator" :related="related" :seo="seo" :region="region">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="space-y-5">
                <NumberInput
                    v-model="originalPrice"
                    label="Original Price"
                    :prefix="activeCurrency.symbol"
                    :min="0"
                    :max="1000000"
                    :slider-max="1000"
                    :step="1"
                    show-slider
                />

                <div class="space-y-2">
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300">
                        Discount Percentage
                    </label>
                    <div class="grid grid-cols-3 sm:grid-cols-6 gap-2">
                        <button
                            v-for="p in discountPresets"
                            :key="p"
                            type="button"
                            @click="discountPct = p"
                            :class="[
                                'rounded-lg py-1.5 text-xs font-bold transition cursor-pointer tabular-nums',
                                discountPct === p
                                    ? 'bg-brand-600 text-white'
                                    : 'bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200 hover:bg-slate-200 dark:hover:bg-slate-700',
                            ]"
                        >
                            {{ p }}%
                        </button>
                    </div>
                    <NumberInput v-model="discountPct" label="Discount (%)" suffix="%" :min="0" :max="100" :step="0.5" />
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <NumberInput
                        v-model="extraDiscountPct"
                        label="Extra Coupon % (opt.)"
                        suffix="%"
                        :min="0"
                        :max="100"
                        :step="0.5"
                    />
                    <NumberInput
                        v-model="salesTaxPct"
                        label="Sales Tax % (opt.)"
                        suffix="%"
                        :min="0"
                        :max="30"
                        :step="0.25"
                    />
                </div>

                <CopyResetBar :copy-text="copyText" @reset="reset" />
            </div>

            <div class="space-y-5">
                <div class="rounded-2xl bg-slate-50 dark:bg-slate-950/60 border border-slate-200 dark:border-slate-800 p-6">
                    <div class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                        Final Price (You Pay)
                    </div>
                    <div class="mt-1 text-4xl sm:text-5xl font-extrabold tracking-tight text-brand-600 dark:text-brand-400 tabular-nums">
                        {{ fmtCurrency(finalPrice) }}
                    </div>
                    <p class="mt-2 text-xs text-slate-500 dark:text-slate-400 tabular-nums">
                        Sale price before tax: {{ fmtCurrency(subtotalAfterDiscount) }}
                        <span v-if="taxAmount > 0"> + Tax {{ fmtCurrency(taxAmount) }}</span>
                    </p>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="rounded-2xl border border-emerald-200 dark:border-emerald-900/60 bg-emerald-50/50 dark:bg-emerald-950/20 p-5">
                        <div class="text-xs font-medium text-emerald-700 dark:text-emerald-300">You Save</div>
                        <div class="mt-1 text-2xl font-extrabold text-emerald-600 dark:text-emerald-400 tabular-nums">
                            {{ fmtCurrency(totalSaved) }}
                        </div>
                        <div class="mt-0.5 text-[11px] font-semibold text-emerald-700/80 dark:text-emerald-300/80 tabular-nums">
                            {{ effectiveDiscountPct.toFixed(1) }}% effective discount
                        </div>
                    </div>
                    <div class="rounded-2xl border border-slate-200 dark:border-slate-800 p-5">
                        <div class="text-xs font-medium text-slate-500 dark:text-slate-400">Sales Tax</div>
                        <div class="mt-1 text-2xl font-extrabold text-slate-900 dark:text-white tabular-nums">
                            {{ fmtCurrency(taxAmount) }}
                        </div>
                        <div class="mt-0.5 text-[11px] text-slate-400 tabular-nums">
                            at {{ salesTaxPct }}% tax rate
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </CalculatorLayout>
</template>
