<script setup>
import { ref, computed } from 'vue';
import CalculatorLayout from '@/Components/CalculatorLayout.vue';
import CopyResetBar from '@/Components/CopyResetBar.vue';
import { useLocale } from '@/composables/useLocale';

const props = defineProps({
    calculator: Object,
    related: Array,
    seo: Object,
    region: String,
});

const { fmtDate, dateFormat } = useLocale(props.region);

const todayIso = () => {
    const d = new Date();
    const y = d.getFullYear();
    const m = String(d.getMonth() + 1).padStart(2, '0');
    const day = String(d.getDate()).padStart(2, '0');
    return `${y}-${m}-${day}`;
};

const dob = ref('1990-03-15');
const targetDate = ref(todayIso());

const reset = () => {
    dob.value = '1990-03-15';
    targetDate.value = todayIso();
};

const result = computed(() => {
    if (!dob.value || !targetDate.value) return null;
    const birth = new Date(`${dob.value}T00:00:00`);
    const target = new Date(`${targetDate.value}T00:00:00`);
    if (Number.isNaN(birth.getTime()) || Number.isNaN(target.getTime())) return null;
    if (target < birth) return { invalid: true };

    let years = target.getFullYear() - birth.getFullYear();
    let months = target.getMonth() - birth.getMonth();
    let days = target.getDate() - birth.getDate();

    if (days < 0) {
        months -= 1;
        const prevMonth = new Date(target.getFullYear(), target.getMonth(), 0);
        days += prevMonth.getDate();
    }
    if (months < 0) {
        years -= 1;
        months += 12;
    }

    const diffMs = target.getTime() - birth.getTime();
    const totalDays = Math.floor(diffMs / (1000 * 60 * 60 * 24));
    const totalWeeks = Math.floor(totalDays / 7);
    const totalMonths = years * 12 + months;
    const totalHours = totalDays * 24;

    // Next birthday countdown
    let nextBday = new Date(target.getFullYear(), birth.getMonth(), birth.getDate());
    if (nextBday < target) {
        nextBday = new Date(target.getFullYear() + 1, birth.getMonth(), birth.getDate());
    }
    const daysToNextBday = Math.ceil((nextBday.getTime() - target.getTime()) / (1000 * 60 * 60 * 24));
    const birthWeekday = birth.toLocaleDateString('en-US', { weekday: 'long' });

    return {
        invalid: false,
        years,
        months,
        days,
        totalMonths,
        totalWeeks,
        totalDays,
        totalHours,
        nextBdayDate: nextBday,
        daysToNextBday,
        birthWeekday,
    };
});

const copyText = computed(() => {
    if (!result.value || result.value.invalid) return 'Please select a valid date of birth.';
    return [
        `Exact Age (${fmtDate(dob.value)} → ${fmtDate(targetDate.value)})`,
        `Age: ${result.value.years} years, ${result.value.months} months, ${result.value.days} days`,
        `Total Days Lived: ${result.value.totalDays.toLocaleString()}`,
        `Next Birthday: ${fmtDate(result.value.nextBdayDate)} (${result.value.daysToNextBday} days away)`,
    ].join('\n');
});
</script>

<template>
    <CalculatorLayout :calculator="calculator" :related="related" :seo="seo" :region="region">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="space-y-5">
                <div class="space-y-1.5">
                    <label for="dob" class="block text-sm font-medium text-slate-700 dark:text-slate-300">
                        Date of Birth
                    </label>
                    <input
                        id="dob"
                        v-model="dob"
                        type="date"
                        class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3.5 py-2.5 text-sm font-semibold focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20"
                    />
                    <p class="text-xs text-slate-500 dark:text-slate-400">
                        Display format ({{ dateFormat }}): <strong>{{ fmtDate(dob) }}</strong>
                    </p>
                </div>

                <div class="space-y-1.5">
                    <label for="target-date" class="block text-sm font-medium text-slate-700 dark:text-slate-300">
                        Calculate Age On
                    </label>
                    <input
                        id="target-date"
                        v-model="targetDate"
                        type="date"
                        class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3.5 py-2.5 text-sm font-semibold focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20"
                    />
                    <p class="text-xs text-slate-500 dark:text-slate-400">
                        Display format ({{ dateFormat }}): <strong>{{ fmtDate(targetDate) }}</strong>
                    </p>
                </div>

                <CopyResetBar :copy-text="copyText" @reset="reset" />
            </div>

            <div>
                <div
                    v-if="result && !result.invalid"
                    class="space-y-4"
                >
                    <div class="rounded-2xl bg-slate-50 dark:bg-slate-950/60 border border-slate-200 dark:border-slate-800 p-5 text-center">
                        <div class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                            Exact Age
                        </div>
                        <div class="mt-2 flex items-baseline justify-center gap-4 tabular-nums">
                            <div>
                                <span class="text-3xl sm:text-4xl font-extrabold text-brand-600 dark:text-brand-400">{{ result.years }}</span>
                                <span class="ml-1 text-xs font-semibold text-slate-500">yrs</span>
                            </div>
                            <div>
                                <span class="text-3xl sm:text-4xl font-extrabold text-slate-900 dark:text-white">{{ result.months }}</span>
                                <span class="ml-1 text-xs font-semibold text-slate-500">mo</span>
                            </div>
                            <div>
                                <span class="text-3xl sm:text-4xl font-extrabold text-slate-900 dark:text-white">{{ result.days }}</span>
                                <span class="ml-1 text-xs font-semibold text-slate-500">days</span>
                            </div>
                        </div>
                        <p class="mt-2 text-xs text-slate-500 dark:text-slate-400">
                            Born on a <strong>{{ result.birthWeekday }}</strong>
                        </p>
                    </div>

                    <div class="grid grid-cols-2 gap-3 text-sm">
                        <div class="rounded-xl border border-slate-200 dark:border-slate-800 p-3.5">
                            <div class="text-xs text-slate-500 dark:text-slate-400">Total Days Lived</div>
                            <div class="text-lg font-bold tabular-nums">{{ result.totalDays.toLocaleString() }}</div>
                        </div>
                        <div class="rounded-xl border border-slate-200 dark:border-slate-800 p-3.5">
                            <div class="text-xs text-slate-500 dark:text-slate-400">Total Weeks</div>
                            <div class="text-lg font-bold tabular-nums">{{ result.totalWeeks.toLocaleString() }}</div>
                        </div>
                        <div class="rounded-xl border border-slate-200 dark:border-slate-800 p-3.5">
                            <div class="text-xs text-slate-500 dark:text-slate-400">Total Months</div>
                            <div class="text-lg font-bold tabular-nums">{{ result.totalMonths.toLocaleString() }}</div>
                        </div>
                        <div class="rounded-xl border border-slate-200 dark:border-slate-800 p-3.5">
                            <div class="text-xs text-slate-500 dark:text-slate-400">Next Birthday In</div>
                            <div class="text-lg font-bold text-emerald-600 dark:text-emerald-400 tabular-nums">
                                {{ result.daysToNextBday === 0 ? 'Today! 🎉' : `${result.daysToNextBday} days` }}
                            </div>
                        </div>
                    </div>
                </div>

                <div v-else class="rounded-2xl border border-amber-200 dark:border-amber-800 bg-amber-50 dark:bg-amber-950/30 p-6 text-sm text-amber-800 dark:text-amber-300">
                    The "Calculate Age On" date must be on or after the Date of Birth.
                </div>
            </div>
        </div>
    </CalculatorLayout>
</template>
