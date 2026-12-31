<script setup>
import { ref } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import {
    BookOpen,
    Clock,
    Calendar,
    CheckCircle2,
    ChevronDown,
    ChevronRight,
    ArrowRight,
    Calculator,
    ShieldCheck,
} from 'lucide-vue-next';
import AppLayout from '@/Layouts/AppLayout.vue';
import AdSlot from '@/Components/AdSlot.vue';

const props = defineProps({
    seo: { type: Object, required: true },
    guide: { type: Object, required: true },
    linkedCalculators: { type: Array, default: () => [] },
    relatedGuides: { type: Array, default: () => [] },
});

const openFaq = ref(-1);
const toggleFaq = (idx) => {
    openFaq.value = openFaq.value === idx ? -1 : idx;
};
</script>

<template>
    <Head :title="seo.title" />

    <AppLayout>
        <div class="mx-auto max-w-3xl space-y-10">
            <!-- Breadcrumb -->
            <nav class="flex flex-wrap items-center gap-1.5 text-xs sm:text-sm text-[#5B6470] dark:text-neutral-400" aria-label="Breadcrumb">
                <Link href="/" class="hover:text-brand-600 dark:hover:text-brand-400">Home</Link>
                <ChevronRight class="h-3.5 w-3.5 shrink-0" />
                <Link href="/guides" class="hover:text-brand-600 dark:hover:text-brand-400">Guides</Link>
                <ChevronRight class="h-3.5 w-3.5 shrink-0" />
                <span class="text-[#1A1D21] dark:text-neutral-200 truncate max-w-[220px] sm:max-w-none">{{ guide.title }}</span>
            </nav>

            <!-- Publication Article -->
            <article class="space-y-8">
                <!-- Header -->
                <header class="space-y-4 border-b border-[#E5E7EB] dark:border-neutral-800 pb-7">
                    <div class="flex flex-wrap items-center gap-x-3 gap-y-1 text-xs font-medium text-[#5B6470] dark:text-neutral-400">
                        <span class="text-brand-600 dark:text-brand-400 font-semibold uppercase tracking-wide">
                            {{ guide.category_label }}
                        </span>
                        <span>·</span>
                        <span>{{ guide.read_time }}</span>
                        <span>·</span>
                        <span>Updated {{ guide.updated_at }}</span>
                    </div>

                    <h1 class="font-serif text-3xl sm:text-4xl font-semibold tracking-tight leading-[1.18] text-[#1A1D21] dark:text-white">
                        {{ guide.title }}
                    </h1>

                    <p class="text-[17px] sm:text-lg leading-relaxed text-[#5B6470] dark:text-neutral-300">
                        {{ guide.excerpt }}
                    </p>

                    <div class="flex flex-wrap items-center gap-2 pt-1 text-xs text-[#5B6470] dark:text-neutral-400">
                        <span class="font-medium text-[#1A1D21] dark:text-neutral-200">{{ guide.author }}</span>
                        <span>·</span>
                        <span>{{ guide.reviewer }}</span>
                    </div>
                </header>

                <!-- Key Takeaways -->
                <section v-if="guide.key_takeaways && guide.key_takeaways.length" class="border-l-2 border-brand-600 bg-white dark:bg-neutral-900 px-5 py-5 space-y-3 rounded-r-md border-t border-r border-b border-t-[#E5E7EB] border-r-[#E5E7EB] border-b-[#E5E7EB] dark:border-t-neutral-800 dark:border-r-neutral-800 dark:border-b-neutral-800">
                    <h2 class="font-sans text-xs font-semibold uppercase tracking-wider text-brand-600 dark:text-brand-400">
                        Key Takeaways
                    </h2>
                    <ul class="space-y-2">
                        <li
                            v-for="(point, idx) in guide.key_takeaways"
                            :key="idx"
                            class="flex items-start gap-2.5 text-[15px] leading-[1.65] text-[#1A1D21] dark:text-neutral-200"
                        >
                            <CheckCircle2 class="h-4 w-4 shrink-0 text-brand-600 dark:text-brand-400 mt-1" />
                            <span>{{ point }}</span>
                        </li>
                    </ul>
                </section>

                <!-- Sections -->
                <div class="space-y-9">
                    <section
                        v-for="(section, sIdx) in guide.sections"
                        :key="sIdx"
                        class="space-y-4"
                    >
                        <h2 class="font-serif text-2xl font-semibold tracking-tight text-[#1A1D21] dark:text-white leading-snug">
                            {{ section.heading }}
                        </h2>

                        <p
                            v-for="(para, pIdx) in section.paragraphs"
                            :key="pIdx"
                            class="text-[16px] sm:text-[17px] leading-[1.72] text-[#1A1D21]/90 dark:text-neutral-300"
                        >
                            {{ para }}
                        </p>

                        <!-- Responsive Comparison Table (horizontal scroll on 375px-414px) -->
                        <div v-if="section.table" class="overflow-x-auto -mx-4 sm:mx-0 px-4 sm:px-0">
                            <div class="inline-block min-w-full align-middle rounded-md border border-[#E5E7EB] dark:border-neutral-800 overflow-hidden bg-white dark:bg-neutral-900">
                                <table class="min-w-full divide-y divide-[#E5E7EB] dark:divide-neutral-800 text-sm">
                                    <thead class="bg-[#F8F9FA] dark:bg-neutral-800/70">
                                        <tr>
                                            <th
                                                v-for="th in section.table.headers"
                                                :key="th"
                                                class="px-3.5 sm:px-4 py-3 text-left font-semibold text-[#1A1D21] dark:text-white whitespace-nowrap"
                                            >
                                                {{ th }}
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-[#E5E7EB] dark:divide-neutral-800">
                                        <tr v-for="(row, rIdx) in section.table.rows" :key="rIdx">
                                            <td
                                                v-for="(cell, cIdx) in row"
                                                :key="cIdx"
                                                :class="[
                                                    'px-3.5 sm:px-4 py-3 text-[#5B6470] dark:text-neutral-300 tabular-nums',
                                                    cIdx === 0 ? 'font-medium text-[#1A1D21] dark:text-white whitespace-nowrap' : '',
                                                ]"
                                            >
                                                {{ cell }}
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- Bullets -->
                        <ul v-if="section.bullets && section.bullets.length" class="space-y-2.5 pl-0">
                            <li
                                v-for="(bullet, bIdx) in section.bullets"
                                :key="bIdx"
                                class="flex items-start gap-3 text-[15px] sm:text-[16px] leading-[1.68] text-[#1A1D21]/90 dark:text-neutral-300"
                            >
                                <span class="mt-2.5 h-1.5 w-1.5 shrink-0 rounded-full bg-brand-600"></span>
                                <span>{{ bullet }}</span>
                            </li>
                        </ul>

                        <div v-if="sIdx === 0" class="py-3">
                            <AdSlot variant="in-content" label="Sponsored · In-Article Ad Slot" />
                        </div>
                    </section>
                </div>

                <!-- Related Calculators -->
                <section v-if="linkedCalculators.length" class="pt-7 border-t border-[#E5E7EB] dark:border-neutral-800 space-y-4">
                    <h2 class="font-serif text-xl font-semibold text-[#1A1D21] dark:text-white">
                        Try the Free Calculators Mentioned in This Guide
                    </h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-px bg-[#E5E7EB] dark:bg-neutral-800 border border-[#E5E7EB] dark:border-neutral-800 rounded-lg overflow-hidden">
                        <Link
                            v-for="calc in linkedCalculators"
                            :key="calc.slug"
                            :href="`/calculators/${calc.slug}`"
                            class="group bg-white dark:bg-neutral-900 p-4 sm:p-5 hover:bg-[#F8F9FA] dark:hover:bg-neutral-800/70"
                        >
                            <div class="font-serif font-semibold text-base text-[#1A1D21] dark:text-white group-hover:text-brand-600 dark:group-hover:text-brand-400">
                                {{ calc.name }}
                            </div>
                            <p class="mt-1 text-xs sm:text-sm text-[#5B6470] dark:text-neutral-400 line-clamp-2">
                                {{ calc.short_description }}
                            </p>
                            <div class="mt-2.5 inline-flex items-center gap-1 text-xs font-semibold text-brand-600 dark:text-brand-400">
                                Open calculator <ArrowRight class="h-3 w-3" />
                            </div>
                        </Link>
                    </div>
                </section>

                <!-- FAQs -->
                <section v-if="guide.faqs && guide.faqs.length" class="pt-7 border-t border-[#E5E7EB] dark:border-neutral-800 space-y-3">
                    <h2 class="font-serif text-xl sm:text-2xl font-semibold text-[#1A1D21] dark:text-white">
                        Frequently Asked Questions
                    </h2>
                    <div class="divide-y divide-[#E5E7EB] dark:divide-neutral-800 border-t border-b border-[#E5E7EB] dark:border-neutral-800">
                        <div v-for="(faq, idx) in guide.faqs" :key="idx">
                            <h3 class="m-0 font-sans">
                                <button
                                    type="button"
                                    :aria-expanded="openFaq === idx"
                                    @click="toggleFaq(idx)"
                                    class="flex w-full items-center justify-between gap-4 py-4 text-left font-semibold text-[15px] sm:text-[16px] text-[#1A1D21] dark:text-white hover:text-brand-600 dark:hover:text-brand-400 cursor-pointer min-h-[44px]"
                                >
                                    <span>{{ faq.question }}</span>
                                    <ChevronDown
                                        :class="[
                                            'h-4 w-4 shrink-0 text-[#5B6470] transition-transform duration-150',
                                            openFaq === idx ? 'rotate-180 text-brand-600' : '',
                                        ]"
                                    />
                                </button>
                            </h3>
                            <div v-show="openFaq === idx" class="pb-4 text-[15px] leading-[1.68] text-[#5B6470] dark:text-neutral-300">
                                {{ faq.answer }}
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Disclaimer -->
                <footer class="border-t border-[#E5E7EB] dark:border-neutral-800 pt-5 text-xs text-[#5B6470] dark:text-neutral-400 leading-relaxed">
                    <strong>Editorial Note:</strong> This guide is provided for educational and informational purposes only and does not constitute personalized financial, tax, legal, or medical advice. Always verify current tax thresholds, lender fees, and regulations with official government sources or a qualified advisor.
                </footer>
            </article>

            <!-- Related Guides -->
            <section v-if="relatedGuides.length" class="pt-6 border-t border-[#E5E7EB] dark:border-neutral-800 space-y-4">
                <div class="flex items-baseline justify-between">
                    <h2 class="font-serif text-xl font-semibold text-[#1A1D21] dark:text-white">More Guides</h2>
                    <Link href="/guides" class="text-xs font-semibold text-brand-600 dark:text-brand-400 hover:underline">
                        View all guides
                    </Link>
                </div>
                <div class="divide-y divide-[#E5E7EB] dark:divide-neutral-800 border-t border-b border-[#E5E7EB] dark:border-neutral-800">
                    <Link
                        v-for="rg in relatedGuides"
                        :key="rg.slug"
                        :href="`/guides/${rg.slug}`"
                        class="group flex flex-col sm:flex-row sm:items-baseline justify-between gap-1.5 py-4 hover:bg-white dark:hover:bg-neutral-900/50 sm:px-3 sm:-mx-3 rounded"
                    >
                        <div>
                            <h3 class="font-serif font-semibold text-base leading-snug text-[#1A1D21] dark:text-white group-hover:text-brand-600 dark:group-hover:text-brand-400">
                                {{ rg.title }}
                            </h3>
                            <p class="mt-1 text-xs sm:text-sm text-[#5B6470] dark:text-neutral-400 line-clamp-2">
                                {{ rg.excerpt }}
                            </p>
                        </div>
                        <span class="text-xs text-[#5B6470] shrink-0 whitespace-nowrap">{{ rg.read_time }}</span>
                    </Link>
                </div>
            </section>
        </div>
    </AppLayout>
</template>
