<script setup>
import { computed } from 'vue';
import { CheckCircle, AlertCircle, Info } from 'lucide-vue-next';

const props = defineProps({
    title: { type: String, required: true },
    value: { type: [String, Number], required: true },
    label: { type: String, default: '' },
    subValue: { type: [String, Number], default: '' },
    subLabel: { type: String, default: '' },
    breakdown: { type: Array, default: () => [] },
    variant: { type: String, default: 'primary' },
    icon: { type: String, default: '' },
    trend: { type: String, default: '' },
    trendLabel: { type: String, default: '' },
    class: { type: String, default: '' },
});

const variantClasses = computed(() => {
    const base = 'rounded-2xl p-5 sm:p-6 transition-all duration-200';
    const variants = {
        primary: 'bg-gradient-to-br from-brand-50 to-brand-100 dark:from-brand-950/50 dark:to-brand-900/50 border border-brand-200/50 dark:border-brand-800/50',
        success: 'bg-gradient-to-br from-emerald-50 to-emerald-100 dark:from-emerald-950/50 dark:to-emerald-900/50 border border-emerald-200/50 dark:border-emerald-800/50',
        warning: 'bg-gradient-to-br from-amber-50 to-amber-100 dark:from-amber-950/50 dark:to-amber-900/50 border border-amber-200/50 dark:border-amber-800/50',
        info: 'bg-gradient-to-br from-blue-50 to-blue-100 dark:from-blue-950/50 dark:to-blue-900/50 border border-blue-200/50 dark:border-blue-800/50',
        neutral: 'bg-white dark:bg-slate-900 border border-slate-200 dark:border-slate-800',
    };
    return `${base} ${variants[props.variant] || variants.primary} ${props.class}`;
});

const iconComponent = computed(() => {
    const icons = {
        'check': CheckCircle,
        'alert': AlertCircle,
        'info': Info,
    };
    return icons[props.icon] || (props.variant === 'success' ? CheckCircle : props.variant === 'warning' ? AlertCircle : Info);
});
</script>

<template>
    <div :class="variantClasses" role="region" :aria-label="`${title} result`">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-2.5 mb-1.5">
                    <component
                        v-if="icon"
                        :is="iconComponent"
                        :class="[
                            'h-5 w-5 shrink-0',
                            variant === 'success' ? 'text-emerald-600 dark:text-emerald-400' :
                            variant === 'warning' ? 'text-amber-600 dark:text-amber-400' :
                            variant === 'info' ? 'text-blue-600 dark:text-blue-400' :
                            'text-brand-600 dark:text-brand-400'
                        ]"
                    />
                    <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-600 dark:text-slate-400">
                        {{ title }}
                    </h3>
                </div>
                <div class="text-3xl sm:text-4xl md:text-5xl font-extrabold tracking-tight tabular-nums text-slate-900 dark:text-white">
                    {{ value }}
                </div>
                <p v-if="label" class="mt-1 text-sm text-slate-500 dark:text-slate-400">{{ label }}</p>
            </div>

            <div v-if="subValue" class="flex flex-col items-end sm:items-end gap-1 shrink-0">
                <div class="text-xl sm:text-2xl font-bold tabular-nums text-brand-600 dark:text-brand-400">
                    {{ subValue }}
                </div>
                <p class="text-xs text-slate-500 dark:text-slate-400 text-right">{{ subLabel }}</p>
                <div v-if="trend" class="flex items-center gap-1 mt-1 px-2 py-0.5 rounded-full text-xs font-semibold"
                    :class="trend.startsWith('-') ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/50 dark:text-emerald-400' : 'bg-amber-100 text-amber-700 dark:bg-amber-900/50 dark:text-amber-400'">
                    {{ trend }} {{ trendLabel }}
                </div>
            </div>
        </div>

        <div v-if="breakdown.length" class="mt-4 pt-4 border-t border-slate-200/50 dark:border-slate-800/50 space-y-2">
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
                <div
                    v-for="(item, idx) in breakdown"
                    :key="idx"
                    class="rounded-xl bg-white/50 dark:bg-slate-800/50 p-3 text-center transition hover:bg-white dark:hover:bg-slate-800"
                >
                    <div class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400 mb-1">
                        {{ item.label }}
                    </div>
                    <div class="text-lg font-bold tabular-nums text-slate-900 dark:text-white"
                        :class="item.color || ''">
                        {{ item.value }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>