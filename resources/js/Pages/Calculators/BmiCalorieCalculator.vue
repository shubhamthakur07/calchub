<script setup>
import { ref, computed } from 'vue';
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

const unitSystem = ref(props.region === 'UK' ? 'metric' : 'imperial');
const sex = ref('male');
const age = ref(30);

// Imperial defaults
const heightFt = ref(5);
const heightIn = ref(9);
const weightLbs = ref(170);

// Metric defaults
const heightCm = ref(175);
const weightKg = ref(77);

const activityMultiplier = ref(1.55);

const activityLevels = [
    { value: 1.2, label: 'Sedentary', desc: 'Little or no exercise' },
    { value: 1.375, label: 'Lightly Active', desc: 'Light exercise 1–3 days/week' },
    { value: 1.55, label: 'Moderately Active', desc: 'Moderate exercise 3–5 days/week' },
    { value: 1.725, label: 'Very Active', desc: 'Hard exercise 6–7 days/week' },
    { value: 1.9, label: 'Extra Active', desc: 'Athlete or physical job' },
];

const reset = () => {
    sex.value = 'male';
    age.value = 30;
    heightFt.value = 5;
    heightIn.value = 9;
    weightLbs.value = 170;
    heightCm.value = 175;
    weightKg.value = 77;
    activityMultiplier.value = 1.55;
};

const totalCm = computed(() => {
    if (unitSystem.value === 'metric') return safeNum(heightCm.value, 175, 50, 275);
    const inches = safeNum(heightFt.value, 5, 2, 8) * 12 + safeNum(heightIn.value, 0, 0, 11);
    return inches * 2.54;
});

const totalKg = computed(() => {
    if (unitSystem.value === 'metric') return safeNum(weightKg.value, 77, 10, 400);
    return safeNum(weightLbs.value, 170, 20, 900) * 0.45359237;
});

const bmi = computed(() => {
    const meters = totalCm.value / 100;
    if (meters <= 0) return 0;
    return totalKg.value / (meters * meters);
});

const bmiCategory = computed(() => {
    const v = bmi.value;
    if (v < 18.5) return { label: 'Underweight', color: 'text-sky-600 dark:text-sky-400', badge: 'bg-sky-50 dark:bg-sky-900/40 text-sky-700 dark:text-sky-300' };
    if (v < 25) return { label: 'Healthy Weight', color: 'text-emerald-600 dark:text-emerald-400', badge: 'bg-emerald-50 dark:bg-emerald-900/40 text-emerald-700 dark:text-emerald-300' };
    if (v < 30) return { label: 'Overweight', color: 'text-amber-600 dark:text-amber-400', badge: 'bg-amber-50 dark:bg-amber-900/40 text-amber-700 dark:text-amber-300' };
    return { label: 'Obese', color: 'text-rose-600 dark:text-rose-400', badge: 'bg-rose-50 dark:bg-rose-900/40 text-rose-700 dark:text-rose-300' };
});

const bmiMarkerPercent = computed(() => {
    const clamped = Math.max(15, Math.min(40, bmi.value));
    return ((clamped - 15) / 25) * 100;
});

// Mifflin-St Jeor Equation
const bmr = computed(() => {
    const base = 10 * totalKg.value + 6.25 * totalCm.value - 5 * safeNum(age.value, 30, 10, 120);
    return sex.value === 'male' ? base + 5 : base - 161;
});

const tdee = computed(() => Math.round(bmr.value * safeNum(activityMultiplier.value, 1.55, 1.2, 2.2)));

const copyText = computed(() =>
    [
        `BMI & Daily Calorie (TDEE) Estimate`,
        `Units: ${unitSystem.value === 'imperial' ? `${heightFt.value}'${heightIn.value}", ${weightLbs.value} lbs` : `${heightCm.value} cm, ${weightKg.value} kg`}`,
        `BMI: ${bmi.value.toFixed(1)} (${bmiCategory.value.label})`,
        `BMR (Resting): ${Math.round(bmr.value)} kcal/day`,
        `Maintenance Calories (TDEE): ${tdee.value} kcal/day`,
        `Mild Weight Loss (-250): ${Math.max(1200, tdee.value - 250)} kcal/day`,
        `Weight Loss (-500): ${Math.max(1200, tdee.value - 500)} kcal/day`,
        `Lean Gain (+300): ${tdee.value + 300} kcal/day`,
    ].join('\n')
);
</script>

<template>
    <CalculatorLayout :calculator="calculator" :related="related" :seo="seo" :region="region">
        <!-- Unit Toggle -->
        <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <div class="inline-flex rounded-xl bg-slate-100 dark:bg-slate-800 p-1">
                <button
                    type="button"
                    @click="unitSystem = 'imperial'"
                    :class="[
                        'rounded-lg px-4 py-1.5 text-sm font-semibold transition cursor-pointer',
                        unitSystem === 'imperial'
                            ? 'bg-white dark:bg-slate-900 text-slate-900 dark:text-white shadow-xs'
                            : 'text-slate-500 dark:text-slate-400',
                    ]"
                >
                    🇺🇸 Imperial (lbs / ft-in)
                </button>
                <button
                    type="button"
                    @click="unitSystem = 'metric'"
                    :class="[
                        'rounded-lg px-4 py-1.5 text-sm font-semibold transition cursor-pointer',
                        unitSystem === 'metric'
                            ? 'bg-white dark:bg-slate-900 text-slate-900 dark:text-white shadow-xs'
                            : 'text-slate-500 dark:text-slate-400',
                    ]"
                >
                    🇬🇧 Metric (kg / cm)
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <!-- Inputs -->
            <div class="space-y-5">
                <div class="grid grid-cols-2 gap-4">
                    <div class="space-y-1.5">
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300">Biological Sex</label>
                        <div class="grid grid-cols-2 rounded-xl bg-slate-100 dark:bg-slate-800 p-1">
                            <button
                                type="button"
                                @click="sex = 'male'"
                                :class="['rounded-lg py-1.5 text-xs font-semibold transition cursor-pointer', sex === 'male' ? 'bg-white dark:bg-slate-900 text-slate-900 dark:text-white shadow-xs' : 'text-slate-500']"
                            >
                                Male
                            </button>
                            <button
                                type="button"
                                @click="sex = 'female'"
                                :class="['rounded-lg py-1.5 text-xs font-semibold transition cursor-pointer', sex === 'female' ? 'bg-white dark:bg-slate-900 text-slate-900 dark:text-white shadow-xs' : 'text-slate-500']"
                            >
                                Female
                            </button>
                        </div>
                    </div>
                    <NumberInput v-model="age" label="Age" suffix="yrs" :min="15" :max="100" :step="1" />
                </div>

                <template v-if="unitSystem === 'imperial'">
                    <div class="grid grid-cols-2 gap-4">
                        <NumberInput v-model="heightFt" label="Height (Feet)" suffix="ft" :min="3" :max="8" :step="1" />
                        <NumberInput v-model="heightIn" label="Height (Inches)" suffix="in" :min="0" :max="11" :step="1" />
                    </div>
                    <NumberInput v-model="weightLbs" label="Weight" suffix="lbs" :min="50" :max="600" :slider-max="350" :step="1" show-slider />
                </template>
                <template v-else>
                    <NumberInput v-model="heightCm" label="Height" suffix="cm" :min="100" :max="240" :step="1" show-slider />
                    <NumberInput v-model="weightKg" label="Weight" suffix="kg" :min="25" :max="280" :slider-max="160" :step="0.5" show-slider />
                </template>

                <div class="space-y-1.5">
                    <label for="activity-level" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Activity Level</label>
                    <select
                        id="activity-level"
                        v-model.number="activityMultiplier"
                        class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-950 px-3.5 py-2.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20"
                    >
                        <option v-for="lvl in activityLevels" :key="lvl.value" :value="lvl.value">
                            {{ lvl.label }} — {{ lvl.desc }}
                        </option>
                    </select>
                </div>

                <CopyResetBar :copy-text="copyText" @reset="reset" />
            </div>

            <!-- Results -->
            <div class="space-y-6">
                <div class="rounded-2xl bg-slate-50 dark:bg-slate-950/60 border border-slate-200 dark:border-slate-800 p-5 space-y-4">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <div class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">Your BMI</div>
                            <div class="mt-1 text-4xl font-extrabold tracking-tight tabular-nums" :class="bmiCategory.color">
                                {{ bmi.toFixed(1) }}
                            </div>
                        </div>
                        <span :class="['rounded-full px-3 py-1 text-xs font-bold', bmiCategory.badge]">
                            {{ bmiCategory.label }}
                        </span>
                    </div>

                    <!-- BMI Visual Scale Bar -->
                    <div>
                        <div class="relative h-3 rounded-full overflow-hidden flex">
                            <div class="bg-sky-400" style="width: 14%"></div>
                            <div class="bg-emerald-500" style="width: 26%"></div>
                            <div class="bg-amber-400" style="width: 20%"></div>
                            <div class="bg-rose-500" style="width: 40%"></div>
                            <span
                                class="absolute top-1/2 -translate-y-1/2 -translate-x-1/2 h-4 w-1.5 rounded-full bg-slate-900 dark:bg-white shadow"
                                :style="{ left: `${bmiMarkerPercent}%` }"
                            ></span>
                        </div>
                        <div class="mt-1.5 flex justify-between text-[10px] font-medium text-slate-400 tabular-nums">
                            <span>15</span>
                            <span>18.5</span>
                            <span>25</span>
                            <span>30</span>
                            <span>40+</span>
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200 dark:border-slate-800 p-5 space-y-4">
                    <div class="flex items-end justify-between border-b border-slate-200 dark:border-slate-800 pb-3">
                        <div>
                            <div class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">Daily Maintenance Calories (TDEE)</div>
                            <div class="text-3xl font-extrabold text-brand-600 dark:text-brand-400 tabular-nums">
                                {{ tdee.toLocaleString() }} <span class="text-sm font-semibold text-slate-500">kcal/day</span>
                            </div>
                        </div>
                        <div class="text-right text-xs text-slate-500">
                            BMR: <strong class="tabular-nums">{{ Math.round(bmr).toLocaleString() }}</strong> kcal
                        </div>
                    </div>

                    <div class="grid grid-cols-3 gap-3 text-center">
                        <div class="rounded-xl bg-slate-50 dark:bg-slate-800/60 p-3">
                            <div class="text-[11px] font-medium text-slate-500 dark:text-slate-400">Mild Loss</div>
                            <div class="mt-0.5 text-base font-bold text-slate-900 dark:text-white tabular-nums">{{ Math.max(1200, tdee - 250).toLocaleString() }}</div>
                            <div class="text-[10px] text-slate-400">−0.5 lb/wk</div>
                        </div>
                        <div class="rounded-xl bg-slate-50 dark:bg-slate-800/60 p-3">
                            <div class="text-[11px] font-medium text-slate-500 dark:text-slate-400">Weight Loss</div>
                            <div class="mt-0.5 text-base font-bold text-emerald-600 dark:text-emerald-400 tabular-nums">{{ Math.max(1200, tdee - 500).toLocaleString() }}</div>
                            <div class="text-[10px] text-slate-400">−1 lb/wk</div>
                        </div>
                        <div class="rounded-xl bg-slate-50 dark:bg-slate-800/60 p-3">
                            <div class="text-[11px] font-medium text-slate-500 dark:text-slate-400">Lean Gain</div>
                            <div class="mt-0.5 text-base font-bold text-amber-600 dark:text-amber-400 tabular-nums">{{ (tdee + 300).toLocaleString() }}</div>
                            <div class="text-[10px] text-slate-400">+0.6 lb/wk</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </CalculatorLayout>
</template>
