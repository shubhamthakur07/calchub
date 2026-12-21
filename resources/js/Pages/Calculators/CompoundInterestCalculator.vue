<script setup>
import { ref, computed } from 'vue';
import CalculatorLayout from '@/Components/CalculatorLayout.vue';
import NumberInput from '@/Components/NumberInput.vue';
import BarChart from '@/Components/BarChart.vue';
import CopyResetBar from '@/Components/CopyResetBar.vue';
import { useLocale } from '@/composables/useLocale';
import { safeNum } from '@/utils/formatters';

const props = defineProps({
    calculator: Object,
    related: Array,
    seo: Object,
    region: String,
});

const { activeCurrency, fmtCurrency, fmtCurrencyCompact, setCurrency } = useLocale(props.region);

const principal = ref(10000);
const contribution = ref(500);
const contributionFreq = ref('monthly'); // 'monthly' | 'annual'
const rate = ref(7);
const years = ref(20);
const compoundFreq = ref(12); // 365 | 12 | 4 | 1

const reset = () => {
    principal.value = 10000;
    contribution.value = 500;
    contributionFreq.value = 'monthly';
    rate.value = 7;
    years.value = 20;
    compoundFreq.value = 12;
};

const projection = computed(() => {
    const P = safeNum(principal.value, 0, 0);
    const C = safeNum(contribution.value, 0, 0);
    const r = safeNum(rate.value, 0, 0, 50) / 100;
    const tYears = Math.max(1, Math.min(60, Math.round(safeNum(years.value, 20, 1, 60))));
    const n = Number(compoundFreq.value) || 12;

    const yearly = [];
    let balance = P;
    let totalContrib = P;

    for (let y = 1; y <= tYears; y++) {
        const startBal = balance;
        if (contributionFreq.value === 'monthly') {
            // Simulate month-by-month with effective monthly rate matching compounding frequency
            const effMonthly = r === 0 ? 0 : Math.pow(1 + r / n, n / 12) - 1;
            for (let m = 1; m <= 12; m++) {
                balance = balance * (1 + effMonthly) + C;
                totalContrib += C;
            }
        } else {
            const effAnnual = r === 0 ? 0 : Math.pow(1 + r / n, n) - 1;
            balance = balance * (1 + effAnnual) + C;
            totalContrib += C;
        }
        yearly.push({
            year: y,
            start: startBal,
            contributions: totalContrib,
            interestTotal: Math.max(0, balance - totalContrib),
            end: balance,
        });
    }
    return yearly;
});

const finalRow = computed(() => projection.value[projection.value.length - 1] || { end: 0, contributions: 0, interestTotal: 0 });

const chartData = computed(() =>
    projection.value.map((r) => ({
        label: `Y${r.year}`,
        primary: r.contributions,
        secondary: r.interestTotal,
    }))
);

const copyText = computed(() =>
    [
        'Compound Interest Projection',
        `Initial Principal: ${fmtCurrency(principal.value, 0)}`,
        `Contribution: ${fmtCurrency(contribution.value, 0)} / ${contributionFreq.value}`,
        `Annual Rate: ${rate.value}% over ${years.value} years`,
        `Total Contributed: ${fmtCurrency(finalRow.value.contributions, 0)}`,
        `Interest Earned: ${fmtCurrency(finalRow.value.interestTotal, 0)}`,
        `Final Balance: ${fmtCurrency(finalRow.value.end, 0)}`,
    ].join('\n')
);
</script>

<template>
    <CalculatorLayout :calculator="calculator" :related="related" :seo="seo" :region="region">
        <!-- Quick USD / GBP Toggle -->
        <div class="mb-5 flex flex-wrap items-center justify-between gap-2">
            <div class="inline-flex rounded-xl bg-slate-100 dark:bg-slate-800 p-1">
                <button
                    type="button"
                    @click="setCurrency('USD')"
                    :class="['rounded-lg px-3 py-1 text-xs font-semibold transition cursor-pointer', activeCurrency.code === 'USD' ? 'bg-white dark:bg-slate-900 shadow-xs text-slate-900 dark:text-white' : 'text-slate-500']"
                >
                    USD ($)
                </button>
                <button
                    type="button"
                    @click="setCurrency('GBP')"
                    :class="['rounded-lg px-3 py-1 text-xs font-semibold transition cursor-pointer', activeCurrency.code === 'GBP' ? 'bg-white dark:bg-slate-900 shadow-xs text-slate-900 dark:text-white' : 'text-slate-500']"
                >
                    GBP (£)
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-12 gap-8">
            <!-- Inputs -->
            <div class="md:col-span-5 space-y-4">
                <NumberInput
                    v-model="principal"
                    label="Initial Principal"
                    :prefix="activeCurrency.symbol"
                    :min="0"
                    :max="10000000"
                    :slider-max="250000"
                    :step="500"
                    show-slider
                />

                <div class="space-y-1.5">
                    <NumberInput
                        v-model="contribution"
                        label="Regular Contribution"
                        :prefix="activeCurrency.symbol"
                        :min="0"
                        :max="1000000"
                        :slider-max="5000"
                        :step="50"
                        show-slider
                    />
                    <div class="flex gap-2">
                        <button
                            v-for="f in ['monthly', 'annual']"
                            :key="f"
                            type="button"
                            @click="contributionFreq = f"
                            :class="[
                                'rounded-lg px-3 py-1 text-xs font-semibold border transition cursor-pointer capitalize',
                                contributionFreq === f
                                    ? 'border-brand-500 bg-brand-50 dark:bg-brand-900/40 text-brand-700 dark:text-brand-300'
                                    : 'border-slate-200 dark:border-slate-700 text-slate-500',
                            ]"
                        >
                            {{ f }}
                        </button>
                    </div>
                </div>

                <NumberInput
                    v-model="rate"
                    label="Estimated Annual Return"
                    suffix="%"
                    :min="0"
                    :max="30"
                    :step="0.25"
                    show-slider
                />

                <NumberInput
                    v-model="years"
                    label="Time Horizon"
                    suffix="yrs"
                    :min="1"
                    :max="50"
                    :step="1"
                    show-slider
                />

                <div class="space-y-1.5">
                    <label for="compound-freq" class="block text-sm font-medium text-slate-700 dark:text-slate-300">
                        Compounding Frequency
                    </label>
                    <select
                        id="compound-freq"
                        v-model.number="compoundFreq"
                        class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3.5 py-2.5 text-sm font-semibold focus:border-brand-500 focus:outline-none"
                    >
                        <option :value="365">Daily (365/yr)</option>
                        <option :value="12">Monthly (12/yr)</option>
                        <option :value="4">Quarterly (4/yr)</option>
                        <option :value="1">Annually (1/yr)</option>
                    </select>
                </div>

                <CopyResetBar :copy-text="copyText" @reset="reset" />
            </div>

            <!-- Results & Chart -->
            <div class="md:col-span-7 space-y-6">
                <div class="rounded-2xl bg-slate-50 dark:bg-slate-950/60 border border-slate-200 dark:border-slate-800 p-5">
                    <div class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                        Future Value After {{ years }} Years
                    </div>
                    <div class="mt-1 text-3xl sm:text-4xl font-extrabold text-brand-600 dark:text-brand-400 tabular-nums">
                        {{ fmtCurrency(finalRow.end, 0) }}
                    </div>

                    <div class="mt-4 grid grid-cols-2 gap-4 pt-4 border-t border-slate-200 dark:border-slate-800">
                        <div>
                            <div class="text-xs text-slate-500 dark:text-slate-400">Total Contributed</div>
                            <div class="text-lg font-bold text-slate-900 dark:text-white tabular-nums">
                                {{ fmtCurrency(finalRow.contributions, 0) }}
                            </div>
                        </div>
                        <div>
                            <div class="text-xs text-slate-500 dark:text-slate-400">Total Interest Earned</div>
                            <div class="text-lg font-bold text-emerald-600 dark:text-emerald-400 tabular-nums">
                                +{{ fmtCurrency(finalRow.interestTotal, 0) }}
                            </div>
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200 dark:border-slate-800 p-4 sm:p-5">
                    <BarChart
                        :data="chartData"
                        primary-label="Contributions"
                        secondary-label="Compound Interest"
                        :format-y="fmtCurrencyCompact"
                    />
                </div>
            </div>
        </div>

        <!-- Year-by-Year Growth Table -->
        <div class="mt-8 pt-6 border-t border-slate-200 dark:border-slate-800">
            <h2 class="text-base font-bold text-slate-900 dark:text-white mb-3">
                Year-by-Year Growth Table
            </h2>
            <div class="max-h-96 overflow-auto rounded-xl border border-slate-200 dark:border-slate-800">
                <table class="w-full text-sm text-left tabular-nums">
                    <thead class="sticky top-0 bg-slate-50 dark:bg-slate-800 text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                        <tr>
                            <th class="px-4 py-2.5">Year</th>
                            <th class="px-4 py-2.5 text-right">Total Contributed</th>
                            <th class="px-4 py-2.5 text-right">Total Interest</th>
                            <th class="px-4 py-2.5 text-right">Ending Balance</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                        <tr v-for="row in projection" :key="row.year" class="hover:bg-slate-50/70 dark:hover:bg-slate-800/40">
                            <td class="px-4 py-2 font-medium">Year {{ row.year }}</td>
                            <td class="px-4 py-2 text-right text-slate-600 dark:text-slate-300">{{ fmtCurrency(row.contributions, 0) }}</td>
                            <td class="px-4 py-2 text-right text-emerald-600 dark:text-emerald-400 font-medium">+{{ fmtCurrency(row.interestTotal, 0) }}</td>
                            <td class="px-4 py-2 text-right font-bold">{{ fmtCurrency(row.end, 0) }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </CalculatorLayout>
</template>
