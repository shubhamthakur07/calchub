<script setup>
import { computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import { ChevronRight, ShieldCheck, Zap } from 'lucide-vue-next';
import AppLayout from '@/Layouts/AppLayout.vue';
import AdSlot from '@/Components/AdSlot.vue';
import SeoContentSection from '@/Components/SeoContentSection.vue';
import ResultSummary from '@/Components/ResultSummary.vue';
import BuyMeACoffeeButton from '@/Components/BuyMeACoffeeButton.vue';

const props = defineProps({
    calculator: { type: Object, required: true },
    related: { type: Array, default: () => [] },
    seo: { type: Object, default: () => ({}) },
    region: { type: String, default: 'US' },
    resultSummary: { type: Object, default: () => ({}) },
    showResultSummary: { type: Boolean, default: true },
});

const routePrefix = computed(() => (props.region === 'UK' ? '/uk' : ''));
</script>

<template>
    <Head>
        <title>{{ seo.title || calculator.h1 }}</title>
        <meta name="description" :content="seo.description || calculator.short_description" />
    </Head>

    <AppLayout>
        <!-- Breadcrumb -->
        <nav class="mb-4 flex flex-wrap items-center gap-1.5 text-xs sm:text-sm font-medium text-slate-500 dark:text-slate-400 overflow-x-auto pb-1" aria-label="Breadcrumb">
            <Link :href="routePrefix || '/'" class="hover:text-brand-600 dark:hover:text-brand-400 transition whitespace-nowrap">
                Home
            </Link>
            <ChevronRight class="h-3.5 w-3.5 shrink-0" />
            <span class="whitespace-nowrap">{{ calculator.category_label }}</span>
            <ChevronRight class="h-3.5 w-3.5 shrink-0" />
            <span class="text-slate-900 dark:text-white whitespace-nowrap">{{ calculator.name }}</span>
        </nav>

        <!-- Page Header (Single H1) -->
        <div class="mb-6 flex flex-col sm:flex-row sm:items-end justify-between gap-3">
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2 mb-2">
                    <span class="inline-flex items-center gap-1 rounded-full bg-brand-50 dark:bg-brand-900/40 px-2.5 py-0.5 text-xs font-semibold text-brand-700 dark:text-brand-300 whitespace-nowrap">
                        <Zap class="h-3 w-3" />
                        Instant Browser Calc
                    </span>
                    <span class="inline-flex items-center gap-1 rounded-full bg-emerald-50 dark:bg-emerald-900/30 px-2.5 py-0.5 text-xs font-semibold text-emerald-700 dark:text-emerald-300 whitespace-nowrap">
                        <ShieldCheck class="h-3 w-3" />
                        100% Private · No Server Calls
                    </span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white leading-tight">
                    {{ calculator.h1 }}
                </h1>
                <p class="mt-1.5 text-sm sm:text-base text-slate-600 dark:text-slate-300 max-w-3xl">
                    {{ calculator.short_description }}
                </p>
            </div>
        </div>

        <!-- Two-Column Layout: Calculator + Sticky Desktop AdSense Sidebar -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-8 xl:col-span-9 min-w-0">
                <!-- Interactive Calculator Tool Card -->
                <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-4 sm:p-5 md:p-7 shadow-xs overflow-hidden animate-fade-in">
                    <slot />
                </div>

                <!-- Result Summary Card (prominent results) -->
                <div v-if="showResultSummary && resultSummary && Object.keys(resultSummary).length" class="mt-6 animate-slide-up">
                    <ResultSummary v-bind="resultSummary" />
                </div>

                <!-- Subtle Dismissible Support Strip -->
                <BuyMeACoffeeButton variant="strip" />

                <!-- SEO Content, Formula, Example, FAQs, Related Links -->
                <SeoContentSection
                    :content="calculator.content"
                    :related="related"
                    :route-prefix="routePrefix"
                />
            </div>

            <!-- Desktop Sidebar with AdSense Slots -->
            <aside class="hidden lg:block lg:col-span-4 xl:col-span-3 space-y-6 sticky top-20">
                <AdSlot variant="sidebar" label="Sponsored · Sidebar Ad" />
                <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-4 sm:p-5 text-sm space-y-3 animate-fade-in-delay">
                    <h2 class="font-bold text-slate-900 dark:text-white">Quick Links</h2>
                    <ul class="space-y-2">
                        <li v-for="item in related" :key="item.slug">
                            <Link
                                :href="`${routePrefix}/calculators/${item.slug}`"
                                class="text-slate-600 dark:text-slate-300 hover:text-brand-600 dark:hover:text-brand-400 transition flex items-center justify-between gap-2"
                            >
                                <span class="truncate">{{ item.name }}</span>
                                <ChevronRight class="h-3.5 w-3.5 shrink-0 text-slate-400" />
                            </Link>
                        </li>
                    </ul>
                </div>
                <AdSlot variant="sidebar-tall" label="Sponsored · Sticky Ad" />
            </aside>
        </div>
    </AppLayout>
</template>
