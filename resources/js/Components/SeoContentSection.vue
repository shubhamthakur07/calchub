<script setup>
import { ref, computed } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';
import { ChevronDown, ArrowRight, BookOpen, Calculator, HelpCircle, Lightbulb, ShieldCheck } from 'lucide-vue-next';
import AdSlot from '@/Components/AdSlot.vue';

const props = defineProps({
    content: { type: Object, required: true },
    related: { type: Array, default: () => [] },
    routePrefix: { type: String, default: '' },
});

const page = usePage();
const relatedGuides = computed(() => page.props.relatedGuides || []);

const openFaq = ref(-1);
const toggleFaq = (idx) => {
    openFaq.value = openFaq.value === idx ? -1 : idx;
};
</script>

<template>
    <div class="mt-8 space-y-8 px-4 sm:px-6">
        <!-- In-content AdSense slot between Calculator and Editorial Guide -->
        <AdSlot variant="in-content" label="Sponsored · In-Content Ad Slot" />

        <!-- Structured SEO Guide -->
        <article class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-4 sm:p-6 md:p-8 shadow-xs space-y-8">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-slate-100 dark:border-slate-800 pb-4 text-xs text-slate-500 dark:text-slate-400">
                <div class="inline-flex items-center gap-1.5 font-medium text-emerald-700 dark:text-emerald-400">
                    <ShieldCheck class="h-4 w-4 shrink-0" />
                    <span>Reviewed by SmartCalcTech Editorial Team · Verified Formula</span>
                </div>
                <span>Updated December 2026</span>
            </div>

            <!-- How It Works -->
            <section class="space-y-3">
                <h2 class="text-xl font-bold tracking-tight text-slate-900 dark:text-white">
                    How It Works
                </h2>
                <p class="text-[15px] sm:text-base leading-relaxed text-slate-600 dark:text-slate-300">
                    {{ content.how_it_works || content.intro }}
                </p>
            </section>

            <!-- How to Use -->
            <section class="space-y-3">
                <div class="flex items-center gap-2.5">
                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-brand-50 dark:bg-brand-900/40 text-brand-600 dark:text-brand-400">
                        <BookOpen class="h-4 w-4" />
                    </div>
                    <h2 class="text-xl font-bold tracking-tight text-slate-900 dark:text-white">
                        How to Use This Calculator
                    </h2>
                </div>
                <ol class="space-y-2.5 pl-1">
                    <li
                        v-for="(step, idx) in content.how_to_use"
                        :key="idx"
                        class="flex items-start gap-3 text-sm sm:text-[15px] leading-relaxed text-slate-600 dark:text-slate-300"
                    >
                        <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-slate-100 dark:bg-slate-800 text-xs font-bold text-slate-700 dark:text-slate-300">
                            {{ idx + 1 }}
                        </span>
                        <span>{{ step }}</span>
                    </li>
                </ol>
            </section>

            <!-- Formula Used -->
            <section class="space-y-3">
                <div class="flex items-center gap-2.5">
                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-emerald-50 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400">
                        <Calculator class="h-4 w-4" />
                    </div>
                    <h2 class="text-xl font-bold tracking-tight text-slate-900 dark:text-white">
                        Formula Used
                    </h2>
                </div>
                <div class="rounded-xl border border-slate-200 dark:border-slate-700/80 bg-slate-50 dark:bg-slate-950/70 p-4 sm:p-5 overflow-hidden">
                    <div class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400 mb-2">
                        {{ content.formula_title }}
                    </div>
                    <code class="block text-sm sm:text-base font-mono font-semibold text-brand-700 dark:text-brand-300 break-words overflow-x-auto whitespace-pre-wrap">
                        {{ content.formula }}
                    </code>
                    <p class="mt-3 text-sm leading-relaxed text-slate-600 dark:text-slate-300">
                        {{ content.formula_notes }}
                    </p>
                </div>
            </section>

            <!-- Worked Example -->
            <section class="space-y-3">
                <div class="flex items-center gap-2.5">
                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-amber-50 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400">
                        <Lightbulb class="h-4 w-4" />
                    </div>
                    <h2 class="text-xl font-bold tracking-tight text-slate-900 dark:text-white">
                        Worked Example
                    </h2>
                </div>
                <div class="rounded-xl border-l-4 border-brand-500 bg-brand-50/50 dark:bg-brand-950/30 p-4 sm:p-5 space-y-3">
                    <h3 class="text-sm sm:text-base font-bold text-slate-900 dark:text-white">
                        {{ content.example_title }}
                    </h3>
                    <ol v-if="content.example_steps && content.example_steps.length" class="space-y-2 pl-1">
                        <li
                            v-for="(step, idx) in content.example_steps"
                            :key="idx"
                            class="flex items-start gap-2.5 text-sm sm:text-[15px] leading-relaxed text-slate-700 dark:text-slate-300"
                        >
                            <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-brand-100 dark:bg-brand-900/50 text-xs font-bold text-brand-700 dark:text-brand-300">
                                {{ idx + 1 }}
                            </span>
                            <span>{{ step }}</span>
                        </li>
                    </ol>
                    <p v-else class="text-sm sm:text-[15px] leading-relaxed text-slate-700 dark:text-slate-300">
                        {{ content.example }}
                    </p>
                    <div
                        v-if="content.example_result"
                        class="rounded-lg bg-white/80 dark:bg-slate-900/80 border border-brand-200 dark:border-brand-800/60 px-3.5 py-2.5 text-xs sm:text-sm font-semibold text-brand-800 dark:text-brand-200"
                    >
                        Result: {{ content.example_result }}
                    </div>
                </div>
            </section>

            <!-- Frequently Asked Questions -->
            <section class="space-y-3 pt-2">
                <div class="flex items-center gap-2.5">
                    <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-violet-50 dark:bg-violet-900/30 text-violet-600 dark:text-violet-400">
                        <HelpCircle class="h-4 w-4" />
                    </div>
                    <h2 class="text-xl font-bold tracking-tight text-slate-900 dark:text-white">
                        Frequently Asked Questions
                    </h2>
                </div>

                <div class="divide-y divide-slate-200 dark:divide-slate-800 rounded-xl border border-slate-200 dark:border-slate-800">
                    <div v-for="(faq, idx) in content.faqs" :key="idx">
                        <h3 class="m-0">
                            <button
                                type="button"
                                :aria-expanded="openFaq === idx"
                                @click="toggleFaq(idx)"
                                class="flex w-full items-center justify-between gap-4 px-4 sm:px-5 py-4 text-left font-semibold text-sm sm:text-[15px] text-slate-900 dark:text-white hover:bg-slate-50 dark:hover:bg-slate-800/50 transition cursor-pointer min-h-[44px]"
                            >
                                <span class="pr-4">{{ faq.question }}</span>
                                <ChevronDown
                                    :class="[
                                        'h-4 w-4 shrink-0 text-slate-400 transition-transform duration-200 flex-shrink-0',
                                        openFaq === idx ? 'rotate-180 text-brand-600' : '',
                                    ]"
                                />
                            </button>
                        </h3>
                        <div
                            v-show="openFaq === idx"
                            class="px-4 sm:px-5 pb-4 text-sm leading-relaxed text-slate-600 dark:text-slate-300"
                        >
                            {{ faq.answer }}
                        </div>
                    </div>
                </div>
            </section>
        </article>

        <!-- Related Editorial Guides -->
        <section v-if="relatedGuides.length" class="space-y-4">
            <div class="flex items-center justify-between gap-3">
                <h2 class="text-lg font-bold tracking-tight text-slate-900 dark:text-white">
                    In-Depth Guides &amp; Examples
                </h2>
                <Link href="/guides" class="text-xs font-semibold text-brand-600 dark:text-brand-400 hover:underline">
                    Browse all guides →
                </Link>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <Link
                    v-for="g in relatedGuides"
                    :key="g.slug"
                    :href="`/guides/${g.slug}`"
                    class="group flex flex-col justify-between rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-4 shadow-xs transition hover:border-brand-400 dark:hover:border-brand-600 hover:shadow-sm"
                >
                    <div>
                        <span class="text-[11px] font-semibold uppercase tracking-wide text-brand-600 dark:text-brand-400">
                            {{ g.category_label }} · {{ g.read_time }}
                        </span>
                        <h3 class="mt-1.5 text-sm font-bold leading-snug text-slate-900 dark:text-white group-hover:text-brand-600 dark:group-hover:text-brand-400 transition">
                            {{ g.title }}
                        </h3>
                        <p class="mt-1 text-xs text-slate-500 dark:text-slate-400 line-clamp-2">
                            {{ g.excerpt }}
                        </p>
                    </div>
                    <div class="mt-3 flex items-center gap-1 text-xs font-semibold text-brand-600 dark:text-brand-400">
                        <span>Read guide</span>
                        <ArrowRight class="h-3.5 w-3.5 transition-transform group-hover:translate-x-0.5" />
                    </div>
                </Link>
            </div>
        </section>

        <!-- Related Calculators Internal Linking Grid -->
        <section v-if="related && related.length" class="space-y-4">
            <h2 class="text-lg font-bold tracking-tight text-slate-900 dark:text-white">
                Related Calculators
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <Link
                    v-for="item in related"
                    :key="item.slug"
                    :href="`${routePrefix}/calculators/${item.slug}`"
                    class="group flex flex-col justify-between rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-4 shadow-xs transition hover:border-brand-400 dark:hover:border-brand-600 hover:shadow-sm"
                >
                    <div>
                        <span class="text-[11px] font-semibold uppercase tracking-wide text-brand-600 dark:text-brand-400">
                            {{ item.category_label }}
                        </span>
                        <h3 class="mt-1 text-base font-bold text-slate-900 dark:text-white group-hover:text-brand-600 dark:group-hover:text-brand-400 transition">
                            {{ item.name }}
                        </h3>
                        <p class="mt-1 text-xs sm:text-sm text-slate-500 dark:text-slate-400 line-clamp-2">
                            {{ item.short_description }}
                        </p>
                    </div>
                    <div class="mt-3 flex items-center gap-1 text-xs font-semibold text-brand-600 dark:text-brand-400">
                        <span>Open calculator</span>
                        <ArrowRight class="h-3.5 w-3.5 transition-transform group-hover:translate-x-0.5" />
                    </div>
                </Link>
            </div>
        </section>
    </div>
</template>
