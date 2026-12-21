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

const runsScored = ref(179);
const oversFaced = ref(19.4);
const battedAllOut = ref(false);

const runsConceded = ref(178);
const oversBowled = ref(20.0);
const bowledAllOut = ref(false);

const matchOvers = ref(20);

const reset = () => {
    runsScored.value = 179;
    oversFaced.value = 19.4;
    battedAllOut.value = false;
    runsConceded.value = 178;
    oversBowled.value = 20.0;
    bowledAllOut.value = false;
    matchOvers.value = 20;
};

// Convert cricket overs notation (e.g., 19.4 -> 19 + 4/6 = 19.6667)
const toDecimalOvers = (val) => {
    const raw = safeNum(val, 0, 0);
    const whole = Math.floor(raw);
    const balls = Math.min(5, Math.round((raw - whole) * 10));
    return whole + balls / 6;
};

const overWarning = (val) => {
    const raw = safeNum(val, 0, 0);
    const dec = Math.round((raw - Math.floor(raw)) * 10);
    return dec > 5;
};

const calc = computed(() => {
    const limit = Math.max(1, safeNum(matchOvers.value, 20, 1, 100));
    const effOversFaced = battedAllOut.value ? limit : toDecimalOvers(oversFaced.value);
    const effOversBowled = bowledAllOut.value ? limit : toDecimalOvers(oversBowled.value);

    const rs = safeNum(runsScored.value, 0, 0);
    const rc = safeNum(runsConceded.value, 0, 0);

    const battingRR = effOversFaced > 0 ? rs / effOversFaced : 0;
    const bowlingRR = effOversBowled > 0 ? rc / effOversBowled : 0;
    const nrr = battingRR - bowlingRR;

    return {
        effOversFaced,
        effOversBowled,
        battingRR,
        bowlingRR,
        nrr,
    };
});

const copyText = computed(() =>
    [
        'Cricket Net Run Rate (NRR) Summary',
        `Runs Scored / Overs: ${runsScored.value} in ${battedAllOut.value ? `${matchOvers.value} (all-out rule)` : oversFaced.value}`,
        `Runs Conceded / Overs: ${runsConceded.value} in ${bowledAllOut.value ? `${matchOvers.value} (all-out rule)` : oversBowled.value}`,
        `Batting Run Rate: ${calc.value.battingRR.toFixed(3)}`,
        `Bowling Run Rate: ${calc.value.bowlingRR.toFixed(3)}`,
        `Net Run Rate (NRR): ${calc.value.nrr >= 0 ? '+' : ''}${calc.value.nrr.toFixed(3)}`,
    ].join('\n')
);
</script>

<template>
    <CalculatorLayout :calculator="calculator" :related="related" :seo="seo" :region="region">
        <!-- Format Preset -->
        <div class="mb-6 flex flex-wrap items-center gap-2">
            <span class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400 mr-1">Match Limit:</span>
            <button
                v-for="m in [{ label: 'T20 (20 ov)', val: 20 }, { label: 'ODI (50 ov)', val: 50 }, { label: 'T10 (10 ov)', val: 10 }]"
                :key="m.val"
                type="button"
                @click="matchOvers = m.val"
                :class="[
                    'rounded-xl border px-3 py-1.5 text-xs font-semibold transition cursor-pointer',
                    matchOvers === m.val
                        ? 'border-brand-500 bg-brand-50 dark:bg-brand-900/40 text-brand-700 dark:text-brand-300'
                        : 'border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300',
                ]"
            >
                {{ m.label }}
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="space-y-6">
                <!-- Batting -->
                <div class="space-y-3 rounded-xl border border-slate-200 dark:border-slate-800 p-4">
                    <div class="text-xs font-bold uppercase tracking-wide text-emerald-600 dark:text-emerald-400">
                        Your Team Batting
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <NumberInput v-model="runsScored" label="Runs Scored" :min="0" :max="10000" :step="1" />
                        <NumberInput
                            v-model="oversFaced"
                            label="Overs Faced"
                            hint="e.g. 19.4"
                            :min="0.1"
                            :max="1000"
                            :step="0.1"
                        />
                    </div>
                    <p v-if="overWarning(oversFaced)" class="text-xs text-amber-600 dark:text-amber-400">
                        Note: Valid balls in an over are .0 to .5 (capped at 5 balls for math).
                    </p>
                    <label class="inline-flex items-center gap-2 text-xs font-medium text-slate-600 dark:text-slate-300 cursor-pointer">
                        <input type="checkbox" v-model="battedAllOut" class="accent-brand-600 h-4 w-4 rounded" />
                        <span>Team bowled all out (uses full {{ matchOvers }} overs per ICC rule)</span>
                    </label>
                </div>

                <!-- Bowling -->
                <div class="space-y-3 rounded-xl border border-slate-200 dark:border-slate-800 p-4">
                    <div class="text-xs font-bold uppercase tracking-wide text-rose-600 dark:text-rose-400">
                        Opposition Batting (Against You)
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <NumberInput v-model="runsConceded" label="Runs Conceded" :min="0" :max="10000" :step="1" />
                        <NumberInput
                            v-model="oversBowled"
                            label="Overs Bowled"
                            hint="e.g. 20.0"
                            :min="0.1"
                            :max="1000"
                            :step="0.1"
                        />
                    </div>
                    <p v-if="overWarning(oversBowled)" class="text-xs text-amber-600 dark:text-amber-400">
                        Note: Valid balls in an over are .0 to .5 (capped at 5 balls for math).
                    </p>
                    <label class="inline-flex items-center gap-2 text-xs font-medium text-slate-600 dark:text-slate-300 cursor-pointer">
                        <input type="checkbox" v-model="bowledAllOut" class="accent-brand-600 h-4 w-4 rounded" />
                        <span>Opposition bowled all out (uses full {{ matchOvers }} overs per ICC rule)</span>
                    </label>
                </div>

                <CopyResetBar :copy-text="copyText" @reset="reset" />
            </div>

            <!-- Results -->
            <div class="space-y-4">
                <div class="rounded-2xl bg-slate-50 dark:bg-slate-950/60 border border-slate-200 dark:border-slate-800 p-6 text-center">
                    <div class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                        Net Run Rate (NRR)
                    </div>
                    <div
                        :class="[
                            'mt-2 text-5xl font-extrabold tracking-tight tabular-nums',
                            calc.nrr >= 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400',
                        ]"
                    >
                        {{ calc.nrr >= 0 ? '+' : '' }}{{ calc.nrr.toFixed(3) }}
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div class="rounded-xl border border-slate-200 dark:border-slate-800 p-4">
                        <div class="text-xs text-slate-500 dark:text-slate-400">Batting Run Rate</div>
                        <div class="mt-1 text-2xl font-bold text-slate-900 dark:text-white tabular-nums">
                            {{ calc.battingRR.toFixed(3) }}
                        </div>
                        <div class="mt-0.5 text-[11px] text-slate-400">
                            Decimal overs: {{ calc.effOversFaced.toFixed(4) }}
                        </div>
                    </div>
                    <div class="rounded-xl border border-slate-200 dark:border-slate-800 p-4">
                        <div class="text-xs text-slate-500 dark:text-slate-400">Bowling Run Rate</div>
                        <div class="mt-1 text-2xl font-bold text-slate-900 dark:text-white tabular-nums">
                            {{ calc.bowlingRR.toFixed(3) }}
                        </div>
                        <div class="mt-0.5 text-[11px] text-slate-400">
                            Decimal overs: {{ calc.effOversBowled.toFixed(4) }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </CalculatorLayout>
</template>
