<script setup>
import { computed, ref } from 'vue';

const props = defineProps({
    modelValue: { type: [Number, String], default: 0 },
    label: { type: String, required: true },
    id: { type: String, default: () => `input-${Math.random().toString(36).slice(2, 9)}` },
    prefix: { type: String, default: '' },
    suffix: { type: String, default: '' },
    min: { type: Number, default: 0 },
    max: { type: Number, default: 1000000 },
    step: { type: Number, default: 1 },
    showSlider: { type: Boolean, default: false },
    sliderMax: { type: Number, default: null },
    hint: { type: String, default: '' },
    tooltip: { type: String, default: '' },
    allowNegative: { type: Boolean, default: false },
    error: { type: String, default: '' },
});

const emit = defineEmits(['update:modelValue']);

const effectiveSliderMax = computed(() => props.sliderMax ?? props.max);

const sliderValue = computed(() => {
    const n = Number(props.modelValue);
    if (!Number.isFinite(n)) return props.min;
    return Math.min(Math.max(n, props.min), effectiveSliderMax.value);
});

const showTooltip = ref(false);

const onInput = (e) => {
    const raw = e.target.value;
    if (raw === '' || raw === '-') {
        emit('update:modelValue', raw === '-' && props.allowNegative ? raw : '');
        return;
    }
    const parsed = parseFloat(raw);
    if (!Number.isFinite(parsed)) return;
    if (!props.allowNegative && parsed < 0) {
        emit('update:modelValue', 0);
        return;
    }
    emit('update:modelValue', parsed);
};

const onSlider = (e) => {
    emit('update:modelValue', parseFloat(e.target.value));
};
</script>

<template>
    <div class="space-y-1.5">
        <div class="flex items-center justify-between gap-2">
            <label :for="id" class="block text-sm sm:text-base font-medium text-slate-700 dark:text-slate-300 flex items-center gap-1.5">
                {{ label }}
                <button
                    v-if="tooltip"
                    type="button"
                    @mouseenter="showTooltip = true"
                    @mouseleave="showTooltip = false"
                    @focus="showTooltip = true"
                    @blur="showTooltip = false"
                    class="inline-flex h-5 w-5 items-center justify-center rounded-full bg-slate-100 dark:bg-slate-800 text-slate-500 dark:text-slate-400 hover:bg-slate-200 dark:hover:bg-slate-700 transition text-[10px] leading-none"
                    aria-label="Help"
                    aria-describedby="tooltip"
                >
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </button>
            </label>
            <span v-if="hint" class="text-xs sm:text-sm text-slate-500 dark:text-slate-400">
                {{ hint }}
            </span>
        </div>

        <div class="relative flex items-center">
            <span
                v-if="prefix"
                class="pointer-events-none absolute left-3 text-sm sm:text-base font-medium text-slate-500 dark:text-slate-400"
            >
                {{ prefix }}
            </span>
            <input
                :id="id"
                type="number"
                :value="modelValue"
                :min="allowNegative ? undefined : min"
                :max="max"
                :step="step"
                inputmode="decimal"
                @input="onInput"
                :class="[
                    'w-full rounded-xl border bg-white dark:bg-slate-900 text-base font-semibold text-slate-900 dark:text-slate-100 tabular-nums shadow-xs transition focus:outline-none focus:ring-2 focus:ring-brand-500/20 h-11',
                    'focus:border-brand-500',
                    error ? 'border-red-300 dark:border-red-700 focus:border-red-500 focus:ring-red-500/20' : 'border-slate-300 dark:border-slate-700',
                    prefix ? 'pl-10' : 'pl-4',
                    suffix ? 'pr-14' : 'pr-4',
                ]"
                :aria-invalid="!!error"
                :aria-describedby="error ? `${id}-error` : (tooltip ? `${id}-tooltip` : undefined)"
            />
            <span
                v-if="suffix"
                class="pointer-events-none absolute right-4 text-xs sm:text-sm font-medium text-slate-500 dark:text-slate-400"
            >
                {{ suffix }}
            </span>
        </div>

        <div v-if="tooltip && showTooltip" :id="`${id}-tooltip`" class="absolute z-50 bottom-full left-0 mb-2 w-72 sm:w-80 rounded-xl bg-slate-900 dark:bg-slate-100 px-3 py-2.5 text-xs sm:text-sm text-white dark:text-slate-900 shadow-lg animate-tooltip-in">
            {{ tooltip }}
            <div class="absolute bottom-[-4px] left-3 w-0 h-0 border-4 border-transparent border-t-slate-900 dark:border-t-slate-100"></div>
        </div>

        <p v-if="error" :id="`${id}-error`" class="text-xs text-red-600 dark:text-red-400 flex items-center gap-1" role="alert">
            <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
            {{ error }}
        </p>

        <input
            v-if="showSlider"
            type="range"
            :min="min"
            :max="effectiveSliderMax"
            :step="step"
            :value="sliderValue"
            :aria-label="`${label} slider`"
            @input="onSlider"
            class="w-full h-2 rounded-lg bg-slate-200 dark:bg-slate-700 appearance-none accent-brand-600 mt-1"
        />
    </div>
</template>
