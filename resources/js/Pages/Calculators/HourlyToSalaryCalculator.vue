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

const direction = ref('hourly-to-salary'); // 'hourly-to-salary' | 'salary-to-hourly'
const hourlyRate = ref(props.region === 'UK' ? 25.64 : 35);
const annualInput = ref(props.region === 'UK' ? 50000 : 72800);
const hoursPerWeek = ref(props.region === 'UK' ? 37.5 : 40);
const weeksPerYear = ref(52);

const reset = () => {
    direction.value = 'hourly-to-salary';
    hourlyRate.value = props.region === 'UK' ? 25.64 : 35;
    annualInput.value = props.region === 'UK' ? 50000 : 72800;
    hoursPerWeek.value = props.region === 'UK' ? 37.5 : 40;
    weeksPerYear.value = 52;
};

const totalAnnualHours = computed(() =>
    Math.max(1, safeNum(hoursPerWeek.value, 40, 1, 100) * safeNum(weeksPerYear.value, 52, 1, 52))
);

const annualGross = computed(() => {
    if (direction.value === 'salary-to-hourly') {
        return safeNum(annualInput.value, 0, 0);
    }
    return safeNum(hourlyRate.value, 0, 0) * totalAnnualHours.value;
});

const breakdown = computed(() => {
    const annual = annualGross.value;
    const hrsPerWeek = safeNum(hoursPerWeek.value, 40, 1, 100);
    const hrsPerDay = hrsPerWeek / 5;
    const hourly = annual / totalAnnualHours.value;
    const daily = hourly * hrsPerDay;
    const weekly = annual / 52;
    const biWeekly = annual / 26;
    const monthly = annual / 12;

    return { hourly, daily, weekly, biWeekly, monthly, annual };
});

const copyText = computed(() =>
    [
        `Gross Pay Breakdown (${hoursPerWeek.value} hrs/wk × ${weeksPerYear.value} wks/yr)`,
        `Hourly: ${fmtCurrency(breakdown.value.hourly)}`,
        `Daily: ${fmtCurrency(breakdown.value.daily)}`,
        `Weekly: ${fmtCurrency(breakdown.value.weekly)}`,
        `Bi-Weekly: ${fmtCurrency(breakdown.value.biWeekly)}`,
        `Monthly: ${fmtCurrency(breakdown.value.monthly)}`,
        `Annual: ${fmtCurrency(breakdown.value.annual, 0)}`,
    ].join('\n')
);
</script>

<template>
    <CalculatorLayout :calculator="calculator" :related="related" :seo="seo" :region="region">
        <!-- Quick Currency & Direction Controls -->
        <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <div class="inline-flex rounded-xl bg-slate-100 dark:bg-slate-800 p-1">
                <button
                    type="button"
                    @click="direction = 'hourly-to-salary'"
                    :class="['rounded-lg px-3.5 py-1.5 text-sm font-semibold transition cursor-pointer', direction === 'hourly-to-salary' ? 'bg-white dark:bg-slate-900 shadow-xs text-slate-900 dark:text-white' : 'text-slate-500']"
                >
                    Hourly → Salary
                </button>
                <button
                    type="button"
                    @click="direction = 'salary-to-hourly'"
                    :class="['rounded-lg px-3.5 py-1.5 text-sm font-semibold transition cursor-pointer', direction === 'salary-to-hourly' ? 'bg-white dark:bg-slate-900 shadow-xs text-slate-900 dark:text-white' : 'text-slate-500']"
                >
                    Salary → Hourly
                </button>
            </div>

            <div class="inline-flex rounded-xl border border-slate-200 dark:border-slate-700 p-0.5 text-xs font-semibold">
                <button
                    v-for="c in ['USD', 'GBP', 'AUD', 'EUR']"
                    :key="c"
                    type="button"
                    @click="setCurrency(c)"
                    :class="['rounded-lg px-2.5 py-1 cursor-pointer', activeCurrency.code === c ? 'bg-brand-600 text-white' : 'text-slate-500']"
                >
                    {{ c }}
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="space-y-5">
                <NumberInput
                    v-if="direction === 'hourly-to-salary'"
                    v-model="hourlyRate"
                    label="Hourly Rate"
                    :prefix="activeCurrency.symbol"
                    :min="0"
                    :max="1000"
                    :slider-max="150"
                    :step="0.5"
                    show-slider
                />
                <NumberInput
                    v-else
                    v-model="annualInput"
                    label="Annual Gross Salary"
                    :prefix="activeCurrency.symbol"
                    :min="0"
                    :max="2000000"
                    :slider-max="250000"
                    :step="1000"
                    show-slider
                />

                <NumberInput
                    v-model="hoursPerWeek"
                    label="Hours per Week"
                    hint="US: 40h · UK: 37.5h"
                    suffix="hrs"
                    :min="1"
                    :max="80"
                    :step="0.5"
                    show-slider
                />

                <NumberInput
                    v-model="weeksPerYear"
                    label="Paid Weeks per Year"
                    hint="52 = paid leave incl."
                    suffix="wks"
                    :min="1"
                    :max="52"
                    :step="1"
                    show-slider
                />

                <p class="text-xs text-slate-500 dark:text-slate-400">
                    Total annual working hours: <strong>{{ totalAnnualHours.toLocaleString() }} hrs/yr</strong>
                </p>

                <CopyResetBar :copy-text="copyText" @reset="reset" />
            </div>

            <div class="grid grid-cols-2 gap-3.5 content-start">
                <div class="col-span-2 rounded-2xl bg-slate-50 dark:bg-slate-950/60 border border-slate-200 dark:border-slate-800 p-5">
                    <div class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                        {{ direction === 'hourly-to-salary' ? 'Annual Gross Salary' : 'Equivalent Hourly Rate' }}
                    </div>
                    <div class="mt-1 text-3xl sm:text-4xl font-extrabold text-brand-600 dark:text-brand-400 tabular-nums">
                        {{ direction === 'hourly-to-salary'
                            ? fmtCurrency(breakdown.annual, 0)
                            : fmtCurrency(breakdown.hourly) }}
                    </div>
                </div>

                <div
                    v-for="item in [
                        { label: 'Hourly', val: fmtCurrency(breakdown.hourly) },
                        { label: 'Daily (5-day wk)', val: fmtCurrency(breakdown.daily) },
                        { label: 'Weekly', val: fmtCurrency(breakdown.weekly) },
                        { label: 'Bi-Weekly', val: fmtCurrency(breakdown.biWeekly) },
                        { label: 'Monthly', val: fmtCurrency(breakdown.monthly) },
                        { label: 'Annual', val: fmtCurrency(breakdown.annual, 0) },
                    ]"
                    :key="item.label"
                    class="rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-3.5"
                >
                    <div class="text-[11px] font-medium text-slate-500 dark:text-slate-400">{{ item.label }}</div>
                    <div class="mt-0.5 text-base sm:text-lg font-bold text-slate-900 dark:text-white tabular-nums">
                        {{ item.val }}
                    </div>
                </div>
            </div>
        </div>
    </CalculatorLayout>
</template>
