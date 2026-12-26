<script setup>
import { ref, computed, onMounted } from 'vue';
import { usePage } from '@inertiajs/vue3';

const props = defineProps({
    variant: {
        type: String,
        default: 'button', // 'button' | 'strip'
        validator: (v) => ['button', 'strip'].includes(v),
    },
    label: {
        type: String,
        default: 'Buy Me a Coffee',
    },
});

const STORAGE_KEY = 'sct_support_strip_dismissed';

const page = usePage();
const dismissed = ref(false);

const supportUrl = computed(
    () => page.props.site?.supportUrl || 'https://paypal.me/Thakur794'
);

const dismiss = () => {
    dismissed.value = true;
    try {
        window.sessionStorage.setItem(STORAGE_KEY, '1');
    } catch {
        // Ignore storage errors (e.g., private browsing)
    }
};

onMounted(() => {
    if (props.variant !== 'strip') return;
    try {
        dismissed.value = window.sessionStorage.getItem(STORAGE_KEY) === '1';
    } catch {
        dismissed.value = false;
    }
});
</script>

<template>
    <!-- Compact Footer / Sidebar Button Variant -->
    <a
        v-if="variant === 'button' && supportUrl"
        :href="supportUrl"
        target="_blank"
        rel="noopener noreferrer"
        class="inline-flex items-center gap-2 rounded-full bg-[#FFDD00] px-3.5 py-1.5 text-xs font-bold text-slate-900 shadow-xs transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#f5d400] hover:shadow-sm focus:outline-none focus:ring-2 focus:ring-amber-400/60 dark:ring-offset-slate-950 whitespace-nowrap"
    >
        <!-- Inline Coffee Cup SVG -->
        <svg
            class="h-4 w-4 shrink-0"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
            stroke-linecap="round"
            stroke-linejoin="round"
            aria-hidden="true"
        >
            <path d="M17 8h1a4 4 0 1 1 0 8h-1" />
            <path d="M3 8h14v9a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4Z" />
            <line x1="6" y1="2" x2="6" y2="4" />
            <line x1="10" y1="2" x2="10" y2="4" />
            <line x1="14" y1="2" x2="14" y2="4" />
        </svg>
        <span>{{ label }}</span>
    </a>

    <!-- Minimal Dismissible Strip Below Calculator Result Card -->
    <div
        v-else-if="variant === 'strip' && supportUrl && !dismissed"
        class="mt-4 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-amber-200/80 dark:border-amber-800/50 bg-amber-50/70 dark:bg-amber-950/25 px-4 py-2.5 text-xs sm:text-sm text-slate-700 dark:text-slate-200"
    >
        <div class="flex items-center gap-2 min-w-0">
            <svg
                class="h-4 w-4 shrink-0 text-amber-600 dark:text-amber-400"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="2"
                stroke-linecap="round"
                stroke-linejoin="round"
                aria-hidden="true"
            >
                <path d="M17 8h1a4 4 0 1 1 0 8h-1" />
                <path d="M3 8h14v9a4 4 0 0 1-4 4H7a4 4 0 0 1-4-4Z" />
                <line x1="6" y1="2" x2="6" y2="4" />
                <line x1="10" y1="2" x2="10" y2="4" />
                <line x1="14" y1="2" x2="14" y2="4" />
            </svg>
            <span class="truncate">Found this calculator helpful?</span>
        </div>

        <div class="flex items-center gap-2 shrink-0">
            <a
                :href="supportUrl"
                target="_blank"
                rel="noopener noreferrer"
                class="inline-flex items-center gap-1.5 rounded-full bg-[#FFDD00] px-3 py-1 text-xs font-bold text-slate-900 shadow-xs transition-all duration-200 hover:-translate-y-0.5 hover:bg-[#f5d400] hover:shadow-sm"
            >
                <span>{{ label }}</span>
            </a>
            <button
                type="button"
                @click="dismiss"
                aria-label="Dismiss support message"
                class="rounded-full p-1 text-slate-400 hover:bg-amber-200/50 hover:text-slate-700 dark:hover:bg-amber-900/40 dark:hover:text-slate-200 transition cursor-pointer"
            >
                <svg class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="18" y1="6" x2="6" y2="18" />
                    <line x1="6" y1="6" x2="18" y2="18" />
                </svg>
            </button>
        </div>
    </div>
</template>
