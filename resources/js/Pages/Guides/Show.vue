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
        <div class="mx-auto max-w-4xl space-y-8">
            <!-- Breadcrumb -->
            <nav class="flex flex-wrap items-center gap-1.5 text-xs font-medium text-slate-500 dark:text-slate-400" aria-label="Breadcrumb">
                <Link href="/" class="hover:text-brand-600 dark:hover:text-brand-400">Home</Link>
                <ChevronRight class="h-3.5 w-3.5" />
                <Link href="/guides" class="hover:text-brand-600 dark:hover:text-brand-400">Guides</Link>
                <ChevronRight class="h-3.5 w-3.5" />
                <span class="text-slate-700 dark:text-slate-200 truncate max-w-[260px] sm:max-w-none">{{ guide.title }}</span>
            </nav>

            <!-- Article -->
            <article class="rounded-3xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 sm:p-10 shadow-xs space-y-8">
                <!-- Header -->
                <header class="space-y-4 border-b border-slate-100 dark:border-slate-800 pb-6">
                    <div class="flex flex-wrap items-center gap-2.5 text-xs font-semibold">
                        <span class="rounded-full bg-brand-50 dark:bg-brand-900/40 px-3 py-1 text-brand-700 dark:text-brand-300">
                            {{ guide.category_label }}
                        </span>
                        <span class="inline-flex items-center gap-1 text-slate-500 dark:text-slate-400">
                            <Clock class="h-3.5 w-3.5" />
                            {{ guide.read_time }}
                        </span>
                        <span class="inline-flex items-center gap-1 text-slate-500 dark:text-slate-400">
                            <Calendar class="h-3.5 w-3.5" />
                            Updated {{ guide.updated_at }}
                        </span>
                    </div>

                    <h1 class="text-2xl sm:text-4xl font-extrabold tracking-tight leading-tight text-slate-900 dark:text-white">
                        {{ guide.title }}
                    </h1>

                    <p class="text-base sm:text-lg leading-relaxed text-slate-600 dark:text-slate-300">
                        {{ guide.excerpt }}
                    </p>

                    <div class="flex flex-wrap items-center gap-3 pt-1 text-xs text-slate-500 dark:text-slate-400">
                        <span class="font-semibold text-slate-700 dark:text-slate-200">By {{ guide.author }}</span>
                        <span>•</span>
                        <span class="inline-flex items-center gap-1 text-emerald-600 dark:text-emerald-400 font-medium">
                            <ShieldCheck class="h-3.5 w-3.5" />
                            {{ guide.reviewer }}
                        </span>
                    </div>
                </header>

                <!-- Key Takeaways -->
                <section v-if="guide.key_takeaways && guide.key_takeaways.length" class="rounded-2xl border border-brand-200/80 dark:border-brand-900/50 bg-brand-50/50 dark:bg-brand-950/30 p-5 sm:p-6 space-y-3">
                    <h2 class="text-sm font-bold uppercase tracking-wider text-brand-700 dark:text-brand-300 flex items-center gap-2">
                        <BookOpen class="h-4 w-4" />
                        Key Takeaways
                    </h2>
                    <ul class="space-y-2">
                        <li
                            v-for="(point, idx) in guide.key_takeaways"
                            :key="idx"
                            class="flex items-start gap-2.5 text-sm leading-relaxed text-slate-700 dark:text-slate-200"
                        >
                            <CheckCircle2 class="h-4 w-4 shrink-0 text-emerald-600 dark:text-emerald-400 mt-0.5" />
                            <span>{{ point }}</span>
                        </li>
                    </ul>
                </section>

                <!-- Sections -->
                <div class="space-y-8">
                    <section
                        v-for="(section, sIdx) in guide.sections"
                        :key="sIdx"
                        class="space-y-4"
                    >
                        <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-slate-900 dark:text-white">
                            {{ section.heading }}
                        </h2>

                        <p
                            v-for="(para, pIdx) in section.paragraphs"
                            :key="pIdx"
                            class="text-[15px] sm:text-base leading-relaxed text-slate-700 dark:text-slate-300"
                        >
                            {{ para }}
                        </p>

                        <!-- Optional Comparison Table -->
                        <div v-if="section.table" class="overflow-x-auto rounded-xl border border-slate-200 dark:border-slate-700">
                            <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-700 text-sm">
                                <thead class="bg-slate-50 dark:bg-slate-800/70">
                                    <tr>
                                        <th
                                            v-for="th in section.table.headers"
                                            :key="th"
                                            class="px-4 py-3 text-left font-bold text-slate-900 dark:text-white"
                                        >
                                            {{ th }}
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-200 dark:divide-slate-800 bg-white dark:bg-slate-900">
                                    <tr v-for="(row, rIdx) in section.table.rows" :key="rIdx">
                                        <td
                                            v-for="(cell, cIdx) in row"
                                            :key="cIdx"
                                            :class="[
                                                'px-4 py-3 text-slate-700 dark:text-slate-300',
                                                cIdx === 0 ? 'font-semibold text-slate-900 dark:text-white' : '',
                                            ]"
                                        >
                                            {{ cell }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <!-- Optional Bullets -->
                        <ul v-if="section.bullets && section.bullets.length" class="space-y-2 pl-1">
                            <li
                                v-for="(bullet, bIdx) in section.bullets"
                                :key="bIdx"
                                class="flex items-start gap-2.5 text-sm sm:text-[15px] leading-relaxed text-slate-700 dark:text-slate-300"
                            >
                                <span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-brand-600"></span>
                                <span>{{ bullet }}</span>
                            </li>
                        </ul>

                        <AdSlot v-if="sIdx === 0" variant="in-content" label="Sponsored · In-Article Ad Slot" />
                    </section>
                </div>

                <!-- Try Related Calculators CTA -->
                <section v-if="linkedCalculators.length" class="rounded-2xl border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-950/60 p-5 sm:p-6 space-y-4">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white flex items-center gap-2">
                        <Calculator class="h-5 w-5 text-brand-600 dark:text-brand-400" />
                        Try the Free Calculators Mentioned in This Guide
                    </h2>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3">
                        <Link
                            v-for="calc in linkedCalculators"
                            :key="calc.slug"
                            :href="`/calculators/${calc.slug}`"
                            class="group rounded-xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-4 transition hover:border-brand-400 dark:hover:border-brand-600 hover:shadow-xs"
                        >
                            <div class="font-bold text-sm text-slate-900 dark:text-white group-hover:text-brand-600 dark:group-hover:text-brand-400">
                                {{ calc.name }}
                            </div>
                            <p class="mt-1 text-xs text-slate-500 dark:text-slate-400 line-clamp-2">
                                {{ calc.short_description }}
                            </p>
                            <div class="mt-2 inline-flex items-center gap-1 text-xs font-semibold text-brand-600 dark:text-brand-400">
                                Open calculator <ArrowRight class="h-3 w-3" />
                            </div>
                        </Link>
                    </div>
                </section>

                <!-- FAQs -->
                <section v-if="guide.faqs && guide.faqs.length" class="space-y-3 pt-2">
                    <h2 class="text-xl font-bold text-slate-900 dark:text-white">
                        Frequently Asked Questions
                    </h2>
                    <div class="divide-y divide-slate-200 dark:divide-slate-800 rounded-xl border border-slate-200 dark:border-slate-800">
                        <div v-for="(faq, idx) in guide.faqs" :key="idx">
                            <button
                                type="button"
                                :aria-expanded="openFaq === idx"
                                @click="toggleFaq(idx)"
                                class="flex w-full items-center justify-between gap-4 px-4 sm:px-5 py-4 text-left font-semibold text-sm sm:text-[15px] text-slate-900 dark:text-white hover:bg-slate-50 dark:hover:bg-slate-800/50 transition cursor-pointer"
                            >
                                <span>{{ faq.question }}</span>
                                <ChevronDown
                                    :class="[
                                        'h-4 w-4 shrink-0 text-slate-400 transition-transform duration-200',
                                        openFaq === idx ? 'rotate-180 text-brand-600' : '',
                                    ]"
                                />
                            </button>
                            <div v-show="openFaq === idx" class="px-4 sm:px-5 pb-4 text-sm leading-relaxed text-slate-600 dark:text-slate-300">
                                {{ faq.answer }}
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Disclaimer -->
                <footer class="border-t border-slate-100 dark:border-slate-800 pt-5 text-xs text-slate-500 dark:text-slate-400 leading-relaxed">
                    <strong>Editorial Note:</strong> This guide is provided for educational and informational purposes only and does not constitute personalized financial, tax, legal, or medical advice. Always verify current tax thresholds, lender fees, and regulations with official government sources or a qualified advisor.
                </footer>
            </article>

            <!-- Related Guides -->
            <section v-if="relatedGuides.length" class="space-y-4">
                <div class="flex items-center justify-between">
                    <h2 class="text-lg font-bold text-slate-900 dark:text-white">More Guides</h2>
                    <Link href="/guides" class="text-xs font-semibold text-brand-600 dark:text-brand-400 hover:underline">
                        View all guides →
                    </Link>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <Link
                        v-for="rg in relatedGuides"
                        :key="rg.slug"
                        :href="`/guides/${rg.slug}`"
                        class="group rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5 shadow-xs transition hover:border-brand-400 dark:hover:border-brand-600"
                    >
                        <div class="text-[11px] font-semibold uppercase tracking-wide text-brand-600 dark:text-brand-400">
                            {{ rg.category_label }} · {{ rg.read_time }}
                        </div>
                        <h3 class="mt-2 font-bold text-sm leading-snug text-slate-900 dark:text-white group-hover:text-brand-600 dark:group-hover:text-brand-400">
                            {{ rg.title }}
                        </h3>
                        <p class="mt-1.5 text-xs text-slate-500 dark:text-slate-400 line-clamp-2">
                            {{ rg.excerpt }}
                        </p>
                    </Link>
                </div>
            </section>
        </div>
    </AppLayout>
</template>
