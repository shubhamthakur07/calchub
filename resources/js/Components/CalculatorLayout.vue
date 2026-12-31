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
        <nav class="mb-4 flex flex-wrap items-center gap-1.5 text-xs sm:text-sm text-[#5B6470] dark:text-neutral-400" aria-label="Breadcrumb">
            <Link :href="routePrefix || '/'" class="hover:text-brand-600 dark:hover:text-brand-400 whitespace-nowrap">
                Home
            </Link>
            <ChevronRight class="h-3.5 w-3.5 shrink-0" />
            <span class="whitespace-nowrap">{{ calculator.category_label }}</span>
            <ChevronRight class="h-3.5 w-3.5 shrink-0" />
            <span class="text-[#1A1D21] dark:text-white font-medium whitespace-nowrap">{{ calculator.name }}</span>
        </nav>

        <!-- Page Header (Single H1, clean editorial hierarchy) -->
        <header class="mb-7 pb-5 border-b border-[#E5E7EB] dark:border-neutral-800 max-w-3xl">
            <h1 class="font-serif text-2xl sm:text-3xl md:text-4xl font-semibold tracking-tight text-[#1A1D21] dark:text-white leading-tight">
                {{ calculator.h1 }}
            </h1>
            <p class="mt-2 text-base sm:text-[17px] text-[#5B6470] dark:text-neutral-300 leading-relaxed">
                {{ calculator.short_description }}
            </p>
        </header>

        <!-- Two-Column Layout: Calculator + Sticky Desktop AdSense Sidebar -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            <div class="lg:col-span-8 xl:col-span-9 min-w-0">
                <!-- Interactive Calculator Tool Surface -->
                <div class="rounded-lg border border-[#E5E7EB] dark:border-neutral-800 bg-white dark:bg-neutral-900 p-4 sm:p-6 md:p-7 overflow-hidden">
                    <slot />
                </div>

                <!-- Result Summary Card (prominent results) -->
                <div v-if="showResultSummary && resultSummary && Object.keys(resultSummary).length" class="mt-6">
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
                <div class="rounded-lg border border-[#E5E7EB] dark:border-neutral-800 bg-white dark:bg-neutral-900 p-5 text-sm space-y-3">
                    <h2 class="font-sans text-xs font-semibold uppercase tracking-wider text-[#5B6470] dark:text-neutral-400">Related Tools</h2>
                    <ul class="divide-y divide-[#E5E7EB] dark:divide-neutral-800">
                        <li v-for="item in related" :key="item.slug" class="py-2 first:pt-0 last:pb-0">
                            <Link
                                :href="`${routePrefix}/calculators/${item.slug}`"
                                class="text-[#1A1D21] dark:text-neutral-200 hover:text-brand-600 dark:hover:text-brand-400 flex items-center justify-between gap-2"
                            >
                                <span class="truncate">{{ item.name }}</span>
                                <ChevronRight class="h-3.5 w-3.5 shrink-0 text-[#5B6470]" />
                            </Link>
                        </li>
                    </ul>
                </div>
                <AdSlot variant="sidebar-tall" label="Sponsored · Sticky Ad" />
            </aside>
        </div>
    </AppLayout>
</template>
