<script setup>
import { computed } from 'vue';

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
    allowNegative: { type: Boolean, default: false },
});

const emit = defineEmits(['update:modelValue']);

const effectiveSliderMax = computed(() => props.sliderMax ?? props.max);

const sliderValue = computed(() => {
    const n = Number(props.modelValue);
    if (!Number.isFinite(n)) return props.min;
    return Math.min(Math.max(n, props.min), effectiveSliderMax.value);
});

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
            <label :for="id" class="block text-sm font-medium text-slate-700 dark:text-slate-300">
                {{ label }}
            </label>
            <span v-if="hint" class="text-xs text-slate-500 dark:text-slate-400">
                {{ hint }}
            </span>
        </div>

        <div class="relative flex items-center">
            <span
                v-if="prefix"
                class="pointer-events-none absolute left-3 text-sm font-medium text-slate-500 dark:text-slate-400"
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
                    'w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 py-2.5 text-sm font-semibold text-slate-900 dark:text-slate-100 tabular-nums shadow-xs transition focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20',
                    prefix ? 'pl-8' : 'pl-3.5',
                    suffix ? 'pr-12' : 'pr-3.5',
                ]"
            />
            <span
                v-if="suffix"
                class="pointer-events-none absolute right-3 text-xs font-medium text-slate-500 dark:text-slate-400"
            >
                {{ suffix }}
            </span>
        </div>

        <input
            v-if="showSlider"
            type="range"
            :min="min"
            :max="effectiveSliderMax"
            :step="step"
            :value="sliderValue"
            :aria-label="`${label} slider`"
            @input="onSlider"
            class="w-full h-1.5 rounded-lg bg-slate-200 dark:bg-slate-700 appearance-none"
        />
    </div>
</template>
