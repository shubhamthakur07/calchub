<script setup>
import { ref, computed } from 'vue';
import { Link } from '@inertiajs/vue3';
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
const routePrefix = computed(() => (props.region === 'UK' ? '/uk' : ''));

const billAmount = ref(120);
const tipPercent = ref(props.region === 'UK' ? 12.5 : 18);
const people = ref(2);
const roundUp = ref(false);

const presets = props.region === 'UK' ? [10, 12.5, 15, 20] : [15, 18, 20, 25];

const reset = () => {
    billAmount.value = 120;
    tipPercent.value = props.region === 'UK' ? 12.5 : 18;
    people.value = 2;
    roundUp.value = false;
};

const rawTip = computed(() => safeNum(billAmount.value, 0, 0) * (safeNum(tipPercent.value, 0, 0, 100) / 100));
const rawTotal = computed(() => safeNum(billAmount.value, 0, 0) + rawTip.value);
const finalTotal = computed(() => (roundUp.value ? Math.ceil(rawTotal.value) : rawTotal.value));
const finalTip = computed(() => Math.max(0, finalTotal.value - safeNum(billAmount.value, 0, 0)));

const splitCount = computed(() => Math.max(1, Math.round(safeNum(people.value, 1, 1, 50))));
const perPersonBill = computed(() => safeNum(billAmount.value, 0, 0) / splitCount.value);
const perPersonTip = computed(() => finalTip.value / splitCount.value);
const perPersonTotal = computed(() => finalTotal.value / splitCount.value);

const copyText = computed(() =>
    [
        `Tip & Bill Split Summary`,
        `Bill Subtotal: ${fmtCurrency(billAmount.value)}`,
        `Tip (${tipPercent.value}%): ${fmtCurrency(finalTip.value)}`,
        `Total Bill: ${fmtCurrency(finalTotal.value)}`,
        `Split Between: ${splitCount.value} ${splitCount.value === 1 ? 'person' : 'people'}`,
        `Per Person Total: ${fmtCurrency(perPersonTotal.value)}`,
        `Per Person Tip: ${fmtCurrency(perPersonTip.value)}`,
    ].join('\n')
);
</script>

<template>
    <CalculatorLayout :calculator="calculator" :related="related" :seo="seo" :region="region">
        <div class="mb-6 rounded-xl border border-brand-200 dark:border-brand-800/60 bg-brand-50/70 dark:bg-brand-950/30 px-4 py-3 text-xs sm:text-sm text-brand-900 dark:text-brand-200 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <span>
                This tool splits restaurant bill tips (15%, 18%, 20%). Looking for the US federal tax deduction on tip income?
            </span>
            <Link
                :href="`${routePrefix}/calculators/no-tax-on-tips-calculator`"
                class="font-semibold text-brand-700 dark:text-brand-300 underline underline-offset-2 whitespace-nowrap hover:text-brand-800 dark:hover:text-brand-100"
            >
                No Tax on Tips Calculator →
            </Link>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="space-y-5">
                <NumberInput
                    v-model="billAmount"
                    label="Bill Amount (Before Tip)"
                    :prefix="activeCurrency.symbol"
                    :min="0"
                    :max="50000"
                    :slider-max="500"
                    :step="1"
                    show-slider
                />

                <div class="space-y-2">
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300">
                        Select Tip Percentage
                    </label>
                    <div class="grid grid-cols-4 gap-2">
                        <button
                            v-for="p in presets"
                            :key="p"
                            type="button"
                            @click="tipPercent = p"
                            :class="[
                                'rounded-xl py-2 text-sm font-bold transition cursor-pointer tabular-nums',
                                tipPercent === p
                                    ? 'bg-brand-600 text-white shadow-xs'
                                    : 'bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-200 hover:bg-slate-200 dark:hover:bg-slate-700',
                            ]"
                        >
                            {{ p }}%
                        </button>
                    </div>
                    <NumberInput v-model="tipPercent" label="Custom Tip %" suffix="%" :min="0" :max="100" :step="0.5" />
                </div>

                <NumberInput
                    v-model="people"
                    label="Split Between (People)"
                    :min="1"
                    :max="50"
                    :slider-max="12"
                    :step="1"
                    show-slider
                />

                <label class="flex items-center gap-2.5 text-sm text-slate-700 dark:text-slate-300 cursor-pointer select-none">
                    <input v-model="roundUp" type="checkbox" class="h-4 w-4 rounded border-slate-300 text-brand-600 focus:ring-brand-500" />
                    <span>Round total bill up to the nearest whole {{ activeCurrency.code }}</span>
                </label>

                <CopyResetBar :copy-text="copyText" @reset="reset" />
            </div>

            <div class="space-y-5">
                <div class="rounded-2xl bg-slate-50 dark:bg-slate-950/60 border border-slate-200 dark:border-slate-800 p-6">
                    <div class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                        Total Per Person
                    </div>
                    <div class="mt-1 text-4xl sm:text-5xl font-extrabold tracking-tight text-brand-600 dark:text-brand-400 tabular-nums">
                        {{ fmtCurrency(perPersonTotal) }}
                    </div>
                    <p class="mt-2 text-xs text-slate-500 dark:text-slate-400 tabular-nums">
                        Includes {{ fmtCurrency(perPersonBill) }} bill + {{ fmtCurrency(perPersonTip) }} tip each
                    </p>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="rounded-2xl border border-slate-200 dark:border-slate-800 p-5">
                        <div class="text-xs font-medium text-slate-500 dark:text-slate-400">Total Tip</div>
                        <div class="mt-1 text-2xl font-extrabold text-emerald-600 dark:text-emerald-400 tabular-nums">
                            {{ fmtCurrency(finalTip) }}
                        </div>
                    </div>
                    <div class="rounded-2xl border border-slate-200 dark:border-slate-800 p-5">
                        <div class="text-xs font-medium text-slate-500 dark:text-slate-400">Total Bill (w/ Tip)</div>
                        <div class="mt-1 text-2xl font-extrabold text-slate-900 dark:text-white tabular-nums">
                            {{ fmtCurrency(finalTotal) }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </CalculatorLayout>
</template>
