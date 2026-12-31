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
    <div class="mt-10 space-y-10">
        <!-- In-content AdSense slot between Calculator and Editorial Guide (clearly separated) -->
        <div class="py-2">
            <AdSlot variant="in-content" label="Sponsored · In-Content Ad Slot" />
        </div>

        <!-- Structured Editorial Explanation (comfortable reading measure) -->
        <article class="rounded-lg border border-[#E5E7EB] dark:border-neutral-800 bg-white dark:bg-neutral-900 p-5 sm:p-8 space-y-8">
            <div class="flex flex-wrap items-center justify-between gap-2 border-b border-[#E5E7EB] dark:border-neutral-800 pb-4 text-xs text-[#5B6470] dark:text-neutral-400">
                <div class="inline-flex items-center gap-1.5 font-medium text-[#1A1D21] dark:text-neutral-200">
                    <ShieldCheck class="h-4 w-4 shrink-0 text-brand-600 dark:text-brand-400" />
                    <span>Reviewed by SmartCalcTech Editorial Team · Verified Formula</span>
                </div>
                <span>Updated December 2026</span>
            </div>

            <div class="max-w-3xl space-y-8">
                <!-- How It Works -->
                <section class="space-y-3">
                    <h2 class="font-serif text-xl sm:text-2xl font-semibold tracking-tight text-[#1A1D21] dark:text-white">
                        How It Works
                    </h2>
                    <p class="text-[16px] sm:text-[17px] leading-[1.7] text-[#1A1D21]/90 dark:text-neutral-300">
                        {{ content.how_it_works || content.intro }}
                    </p>
                </section>

                <!-- How to Use -->
                <section class="space-y-3 pt-6 border-t border-[#E5E7EB] dark:border-neutral-800">
                    <h2 class="font-serif text-xl sm:text-2xl font-semibold tracking-tight text-[#1A1D21] dark:text-white">
                        How to Use This Calculator
                    </h2>
                    <ol class="space-y-2.5 pl-0">
                        <li
                            v-for="(step, idx) in content.how_to_use"
                            :key="idx"
                            class="flex items-start gap-3 text-[15px] sm:text-[16px] leading-[1.65] text-[#5B6470] dark:text-neutral-300"
                        >
                            <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded border border-[#E5E7EB] dark:border-neutral-700 bg-[#F8F9FA] dark:bg-neutral-800 text-xs font-semibold text-[#1A1D21] dark:text-neutral-200 tabular-nums">
                                {{ idx + 1 }}
                            </span>
                            <span>{{ step }}</span>
                        </li>
                    </ol>
                </section>

                <!-- Formula Used -->
                <section class="space-y-3 pt-6 border-t border-[#E5E7EB] dark:border-neutral-800">
                    <h2 class="font-serif text-xl sm:text-2xl font-semibold tracking-tight text-[#1A1D21] dark:text-white">
                        Formula Used
                    </h2>
                    <div class="rounded-lg border border-[#E5E7EB] dark:border-neutral-700 bg-[#F8F9FA] dark:bg-neutral-950 p-4 sm:p-5 overflow-x-auto">
                        <div class="text-xs font-semibold uppercase tracking-wide text-[#5B6470] dark:text-neutral-400 mb-2">
                            {{ content.formula_title }}
                        </div>
                        <code class="block text-sm sm:text-base font-mono font-semibold text-brand-700 dark:text-brand-300 break-words whitespace-pre-wrap">
                            {{ content.formula }}
                        </code>
                        <p class="mt-3 text-sm leading-relaxed text-[#5B6470] dark:text-neutral-300">
                            {{ content.formula_notes }}
                        </p>
                    </div>
                </section>

                <!-- Worked Example -->
                <section class="space-y-3 pt-6 border-t border-[#E5E7EB] dark:border-neutral-800">
                    <h2 class="font-serif text-xl sm:text-2xl font-semibold tracking-tight text-[#1A1D21] dark:text-white">
                        Worked Example
                    </h2>
                    <div class="border-l-2 border-brand-600 pl-4 sm:pl-5 py-1 space-y-3">
                        <h3 class="font-serif text-base sm:text-lg font-semibold text-[#1A1D21] dark:text-white">
                            {{ content.example_title }}
                        </h3>
                        <ol v-if="content.example_steps && content.example_steps.length" class="space-y-2 pl-0">
                            <li
                                v-for="(step, idx) in content.example_steps"
                                :key="idx"
                                class="flex items-start gap-2.5 text-[15px] sm:text-[16px] leading-[1.65] text-[#5B6470] dark:text-neutral-300"
                            >
                                <span class="font-semibold text-[#1A1D21] dark:text-neutral-200 tabular-nums shrink-0">
                                    {{ idx + 1 }}.
                                </span>
                                <span>{{ step }}</span>
                            </li>
                        </ol>
                        <p v-else class="text-[15px] sm:text-[16px] leading-[1.65] text-[#5B6470] dark:text-neutral-300">
                            {{ content.example }}
                        </p>
                        <div
                            v-if="content.example_result"
                            class="rounded-md bg-[#F8F9FA] dark:bg-neutral-800 border border-[#E5E7EB] dark:border-neutral-700 px-3.5 py-2.5 text-sm font-semibold text-[#1A1D21] dark:text-white"
                        >
                            Result: {{ content.example_result }}
                        </div>
                    </div>
                </section>

                <!-- Frequently Asked Questions -->
                <section class="space-y-3 pt-6 border-t border-[#E5E7EB] dark:border-neutral-800">
                    <h2 class="font-serif text-xl sm:text-2xl font-semibold tracking-tight text-[#1A1D21] dark:text-white">
                        Frequently Asked Questions
                    </h2>

                    <div class="divide-y divide-[#E5E7EB] dark:divide-neutral-800 border-t border-b border-[#E5E7EB] dark:border-neutral-800">
                        <div v-for="(faq, idx) in content.faqs" :key="idx">
                            <h3 class="m-0 font-sans">
                                <button
                                    type="button"
                                    :aria-expanded="openFaq === idx"
                                    @click="toggleFaq(idx)"
                                    class="flex w-full items-center justify-between gap-4 py-4 text-left font-semibold text-[15px] sm:text-[16px] text-[#1A1D21] dark:text-white hover:text-brand-600 dark:hover:text-brand-400 cursor-pointer min-h-[44px]"
                                >
                                    <span class="pr-4">{{ faq.question }}</span>
                                    <ChevronDown
                                        :class="[
                                            'h-4 w-4 shrink-0 text-[#5B6470] transition-transform duration-150',
                                            openFaq === idx ? 'rotate-180 text-brand-600' : '',
                                        ]"
                                    />
                                </button>
                            </h3>
                            <div
                                v-show="openFaq === idx"
                                class="pb-4 text-[15px] leading-[1.65] text-[#5B6470] dark:text-neutral-300"
                            >
                                {{ faq.answer }}
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </article>

        <!-- Related Editorial Guides -->
        <section v-if="relatedGuides.length" class="space-y-4">
            <div class="flex items-baseline justify-between gap-3 border-b border-[#E5E7EB] dark:border-neutral-800 pb-2.5">
                <h2 class="font-serif text-lg sm:text-xl font-semibold tracking-tight text-[#1A1D21] dark:text-white">
                    In-Depth Guides &amp; Examples
                </h2>
                <Link href="/guides" class="text-xs font-semibold text-brand-600 dark:text-brand-400 hover:underline shrink-0">
                    Browse all guides
                </Link>
            </div>
            <div class="divide-y divide-[#E5E7EB] dark:divide-neutral-800 border-t border-b border-[#E5E7EB] dark:border-neutral-800 bg-white dark:bg-neutral-900">
                <Link
                    v-for="g in relatedGuides"
                    :key="g.slug"
                    :href="`/guides/${g.slug}`"
                    class="group flex flex-col sm:flex-row sm:items-baseline justify-between gap-1.5 px-4 sm:px-5 py-4 hover:bg-[#F8F9FA] dark:hover:bg-neutral-800/60"
                >
                    <div>
                        <h3 class="font-serif text-base font-semibold text-[#1A1D21] dark:text-white group-hover:text-brand-600 dark:group-hover:text-brand-400 leading-snug">
                            {{ g.title }}
                        </h3>
                        <p class="mt-1 text-xs sm:text-sm text-[#5B6470] dark:text-neutral-400 line-clamp-2">
                            {{ g.excerpt }}
                        </p>
                    </div>
                    <span class="text-xs text-[#5B6470] shrink-0 whitespace-nowrap">{{ g.read_time }}</span>
                </Link>
            </div>
        </section>

        <!-- Related Calculators Internal Linking Grid -->
        <section v-if="related && related.length" class="space-y-4">
            <h2 class="font-serif text-lg sm:text-xl font-semibold tracking-tight text-[#1A1D21] dark:text-white">
                Related Calculators
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-px bg-[#E5E7EB] dark:bg-neutral-800 border border-[#E5E7EB] dark:border-neutral-800 rounded-lg overflow-hidden">
                <Link
                    v-for="item in related"
                    :key="item.slug"
                    :href="`${routePrefix}/calculators/${item.slug}`"
                    class="group flex flex-col justify-between bg-white dark:bg-neutral-900 p-4 hover:bg-[#F8F9FA] dark:hover:bg-neutral-800/70"
                >
                    <div>
                        <span class="text-[11px] font-semibold uppercase tracking-wide text-[#5B6470] dark:text-neutral-400">
                            {{ item.category_label }}
                        </span>
                        <h3 class="mt-1 font-serif text-base font-semibold text-[#1A1D21] dark:text-white group-hover:text-brand-600 dark:group-hover:text-brand-400">
                            {{ item.name }}
                        </h3>
                        <p class="mt-1 text-xs text-[#5B6470] dark:text-neutral-400 line-clamp-2">
                            {{ item.short_description }}
                        </p>
                    </div>
                    <div class="mt-3 inline-flex items-center gap-1 text-xs font-semibold text-brand-600 dark:text-brand-400">
                        <span>Open calculator</span>
                        <ArrowRight class="h-3.5 w-3.5" />
                    </div>
                </Link>
            </div>
        </section>
    </div>
</template>
