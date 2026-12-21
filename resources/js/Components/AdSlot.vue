<script setup>
defineProps({
    variant: {
        type: String,
        default: 'banner', // 'banner' | 'in-content' | 'sidebar' | 'sidebar-tall'
    },
    label: {
        type: String,
        default: 'Advertisement',
    },
});

const variantClasses = {
    banner: 'min-h-[90px] w-full max-w-[970px] mx-auto',
    'in-content': 'min-h-[120px] sm:min-h-[140px] w-full',
    sidebar: 'min-h-[250px] w-full',
    'sidebar-tall': 'min-h-[420px] w-full',
};
</script>

<template>
    <div
        role="complementary"
        :aria-label="label"
        :class="[
            'flex flex-col items-center justify-center rounded-xl border border-dashed border-slate-300/80 dark:border-slate-700/80 bg-slate-100/60 dark:bg-slate-900/40 px-4 py-3 text-center select-none overflow-hidden',
            variantClasses[variant] || variantClasses.banner,
        ]"
    >
        <span class="text-[10px] font-semibold uppercase tracking-widest text-slate-400 dark:text-slate-500">
            {{ label }}
        </span>
        <span class="mt-1 text-xs text-slate-400/90 dark:text-slate-500/90">
            AdSense Slot · CLS-Safe Reserved Space
        </span>
    </div>
</template>
