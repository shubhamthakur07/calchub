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

const plan = ref('domestic'); // 'domestic' | 'international' | 'custom'
const bearer = ref('merchant'); // 'merchant' | 'customer'
const amount = ref(10000);
const feePct = ref(2);
const gstPct = ref(18);
const applyGst = ref(true);

const setPlan = (p) => {
    plan.value = p;
    if (p === 'domestic') feePct.value = 2;
    else if (p === 'international') feePct.value = 3;
};

const reset = () => {
    plan.value = 'domestic';
    bearer.value = 'merchant';
    amount.value = 10000;
    feePct.value = 2;
    gstPct.value = 18;
    applyGst.value = true;
};

const result = computed(() => {
    const base = safeNum(amount.value, 0, 0);
    const r = safeNum(feePct.value, 0, 0, 25) / 100;
    const g = applyGst.value ? safeNum(gstPct.value, 0, 0, 30) / 100 : 0;
    const effRate = r * (1 + g);

    if (bearer.value === 'customer') {
        const denom = Math.max(0.01, 1 - effRate);
        const totalCharged = base / denom;
        const gatewayFee = totalCharged * r;
        const gstOnFee = gatewayFee * g;
        const totalDeduction = gatewayFee + gstOnFee;
        return {
            totalCharged,
            gatewayFee,
            gstOnFee,
            totalDeduction,
            settlement: base,
            effectivePct: effRate * 100,
        };
    }

    const gatewayFee = base * r;
    const gstOnFee = gatewayFee * g;
    const totalDeduction = gatewayFee + gstOnFee;
    return {
        totalCharged: base,
        gatewayFee,
        gstOnFee,
        totalDeduction,
        settlement: Math.max(0, base - totalDeduction),
        effectivePct: effRate * 100,
    };
});

const chartSegments = computed(() => [
    {
        label: 'Bank Settlement',
        value: result.value.settlement,
        formatted: fmtCurrency(result.value.settlement),
        color: '#10b981',
    },
    {
        label: 'Gateway Fee',
        value: result.value.gatewayFee,
        formatted: fmtCurrency(result.value.gatewayFee),
        color: '#1665e8',
    },
    ...(result.value.gstOnFee > 0
        ? [{
            label: `GST on Fee (${gstPct.value}%)`,
            value: result.value.gstOnFee,
            formatted: fmtCurrency(result.value.gstOnFee),
            color: '#f59e0b',
        }]
        : []),
]);

const copyText = computed(() =>
    [
        `Razorpay Settlement (${bearer.value === 'customer' ? 'Customer Pays Fee' : 'Merchant Absorbs Fee'})`,
        `Order Charged: ${fmtCurrency(result.value.totalCharged)}`,
        `Gateway Fee (${feePct.value}%): ${fmtCurrency(result.value.gatewayFee)}`,
        `GST on Fee: ${fmtCurrency(result.value.gstOnFee)}`,
        `Total Deduction: ${fmtCurrency(result.value.totalDeduction)} (${result.value.effectivePct.toFixed(2)}%)`,
        `Net Settlement: ${fmtCurrency(result.value.settlement)}`,
    ].join('\n')
);
</script>

<template>
    <CalculatorLayout :calculator="calculator" :related="related" :seo="seo" :region="region">
        <!-- Plan Toggle -->
        <div class="mb-5 flex flex-wrap gap-2">
            <button
                v-for="p in [{ id: 'domestic', label: 'Standard Domestic (2%)' }, { id: 'international', label: 'International / Amex (3%)' }, { id: 'custom', label: 'Custom Rate' }]"
                :key="p.id"
                type="button"
                @click="setPlan(p.id)"
                :class="[
                    'rounded-xl border px-3.5 py-2 text-xs sm:text-sm font-semibold transition cursor-pointer',
                    plan === p.id
                        ? 'border-brand-500 bg-brand-50 dark:bg-brand-900/40 text-brand-700 dark:text-brand-300'
                        : 'border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300',
                ]"
            >
                {{ p.label }}
            </button>
        </div>

        <!-- Who bears fee toggle -->
        <div class="mb-6">
            <label class="block text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400 mb-2">
                Who Bears the Fee?
            </label>
            <div class="inline-flex rounded-xl bg-slate-100 dark:bg-slate-800 p-1">
                <button
                    type="button"
                    @click="bearer = 'merchant'"
                    :class="['rounded-lg px-4 py-1.5 text-sm font-semibold transition cursor-pointer', bearer === 'merchant' ? 'bg-white dark:bg-slate-900 shadow-xs text-slate-900 dark:text-white' : 'text-slate-500']"
                >
                    Merchant Absorbs
                </button>
                <button
                    type="button"
                    @click="bearer = 'customer'"
                    :class="['rounded-lg px-4 py-1.5 text-sm font-semibold transition cursor-pointer', bearer === 'customer' ? 'bg-white dark:bg-slate-900 shadow-xs text-slate-900 dark:text-white' : 'text-slate-500']"
                >
                    Customer Pays
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="space-y-5">
                <NumberInput
                    v-model="amount"
                    :label="bearer === 'customer' ? 'Target Settlement Amount' : 'Order / Transaction Amount'"
                    :prefix="activeCurrency.symbol"
                    :min="1"
                    :max="10000000"
                    :slider-max="50000"
                    :step="100"
                    show-slider
                />

                <div class="grid grid-cols-2 gap-4">
                    <NumberInput
                        v-model="feePct"
                        label="Gateway Fee (%)"
                        suffix="%"
                        :min="0"
                        :max="15"
                        :step="0.1"
                    />
                    <NumberInput
                        v-model="gstPct"
                        label="GST on Fee (%)"
                        suffix="%"
                        :min="0"
                        :max="30"
                        :step="1"
                    />
                </div>

                <label class="inline-flex items-center gap-2 text-sm text-slate-700 dark:text-slate-300 cursor-pointer">
                    <input type="checkbox" v-model="applyGst" class="rounded border-slate-300 accent-brand-600 h-4 w-4" />
                    <span>Apply GST on payment gateway fee</span>
                </label>

                <CopyResetBar :copy-text="copyText" @reset="reset" />
            </div>

            <div class="space-y-6">
                <div class="rounded-2xl bg-slate-50 dark:bg-slate-950/60 border border-slate-200 dark:border-slate-800 p-5">
                    <div class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                        {{ bearer === 'customer' ? 'Total Amount Customer Pays' : 'Net Bank Settlement' }}
                    </div>
                    <div class="mt-1 text-3xl sm:text-4xl font-extrabold text-brand-600 dark:text-brand-400 tabular-nums">
                        {{ fmtCurrency(bearer === 'customer' ? result.totalCharged : result.settlement) }}
                    </div>
                    <p class="mt-1 text-xs text-slate-500 dark:text-slate-400">
                        Effective fee rate: {{ result.effectivePct.toFixed(2) }}%
                    </p>

                    <div class="mt-4 grid grid-cols-3 gap-2 pt-4 border-t border-slate-200 dark:border-slate-800 text-xs sm:text-sm">
                        <div>
                            <div class="text-[11px] text-slate-500">Gateway Fee</div>
                            <div class="font-bold text-slate-900 dark:text-white tabular-nums">{{ fmtCurrency(result.gatewayFee) }}</div>
                        </div>
                        <div>
                            <div class="text-[11px] text-slate-500">GST on Fee</div>
                            <div class="font-bold text-amber-600 dark:text-amber-400 tabular-nums">{{ fmtCurrency(result.gstOnFee) }}</div>
                        </div>
                        <div>
                            <div class="text-[11px] text-slate-500">Settlement</div>
                            <div class="font-bold text-emerald-600 dark:text-emerald-400 tabular-nums">{{ fmtCurrency(result.settlement) }}</div>
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200 dark:border-slate-800 p-5">
                    <DonutChart
                        :segments="chartSegments"
                        center-label="Total Charged"
                        :center-value="fmtCurrency(result.totalCharged)"
                    />
                </div>
            </div>
        </div>
    </CalculatorLayout>
</template>
