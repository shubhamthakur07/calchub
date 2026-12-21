<script setup>
import { ref } from 'vue';
import { Copy, Check, RotateCcw } from 'lucide-vue-next';
import { copyToClipboard } from '@/utils/formatters';

const props = defineProps({
    copyText: { type: String, required: true },
    copyLabel: { type: String, default: 'Copy Result' },
});

const emit = defineEmits(['reset']);

const copied = ref(false);
let timer = null;

const handleCopy = async () => {
    const ok = await copyToClipboard(props.copyText);
    if (ok) {
        copied.value = true;
        clearTimeout(timer);
        timer = setTimeout(() => {
            copied.value = false;
        }, 2000);
    }
};
</script>

<template>
    <div class="flex flex-wrap items-center gap-2.5 pt-2">
        <button
            type="button"
            @click="handleCopy"
            class="inline-flex items-center gap-2 rounded-xl bg-brand-600 px-4 py-2 text-sm font-semibold text-white shadow-xs transition hover:bg-brand-700 focus:outline-none focus:ring-2 focus:ring-brand-500/40 cursor-pointer"
        >
            <Check v-if="copied" class="h-4 w-4" />
            <Copy v-else class="h-4 w-4" />
            <span>{{ copied ? 'Copied!' : copyLabel }}</span>
        </button>

        <button
            type="button"
            @click="emit('reset')"
            class="inline-flex items-center gap-2 rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-4 py-2 text-sm font-medium text-slate-700 dark:text-slate-200 transition hover:bg-slate-100 dark:hover:bg-slate-800 focus:outline-none focus:ring-2 focus:ring-slate-400/30 cursor-pointer"
        >
            <RotateCcw class="h-4 w-4" />
            <span>Reset</span>
        </button>
    </div>
</template>
