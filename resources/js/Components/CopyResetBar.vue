<script setup>
import { ref, computed } from 'vue';
import { Copy, Check, RotateCcw } from 'lucide-vue-next';
import { copyToClipboard } from '@/utils/formatters';

const props = defineProps({
    copyText: { type: String, required: true },
    copyLabel: { type: String, default: 'Copy Result' },
    resetLabel: { type: String, default: 'Reset' },
});

const emit = defineEmits(['reset']);

const copied = ref(false);
let timer = null;

const copyButtonClass = computed(() => [
    'inline-flex items-center gap-2 rounded-xl px-4 py-2.5 text-sm font-semibold transition-all duration-200 cursor-pointer min-h-[44px]',
    'focus:outline-none focus:ring-2 focus:ring-offset-2 dark:focus:ring-offset-slate-900',
    copied
        ? 'bg-emerald-600 text-white focus:ring-emerald-500/40'
        : 'bg-brand-600 text-white hover:bg-brand-700 focus:ring-brand-500/40',
]);

const handleCopy = async () => {
    const ok = await copyToClipboard(props.copyText);
    if (ok) {
        copied.value = true;
        clearTimeout(timer);
        timer = setTimeout(() => {
            copied.value = false;
        }, 2500);
    }
};
</script>

<template>
    <div class="flex flex-wrap items-center gap-2.5 pt-2" role="group" aria-label="Calculator actions">
        <button
            type="button"
            @click="handleCopy"
            :class="copyButtonClass"
            :aria-pressed="copied"
        >
            <Check v-if="copied" class="h-4 w-4 animate-bounce-in" />
            <Copy v-else class="h-4 w-4" />
            <span>{{ copied ? 'Copied!' : copyLabel }}</span>
        </button>

        <button
            type="button"
            @click="emit('reset')"
            class="inline-flex items-center gap-2 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2.5 text-sm font-medium text-slate-700 dark:text-slate-200 transition-all duration-200 hover:bg-slate-100 dark:hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-400/30 focus:border-transparent cursor-pointer min-h-[44px]"
        >
            <RotateCcw class="h-4 w-4" />
            <span>{{ resetLabel }}</span>
        </button>
    </div>
</template>
