<script setup>
import { ref, computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import {
    Search,
    ArrowRight,
    ShieldCheck,
    Zap,
    Globe,
    Smartphone,
    Home,
    TrendingUp,
    CreditCard,
    BarChart3,
    Receipt,
    Percent,
    Wallet,
    Clock,
    Trophy,
    Calendar,
    Landmark,
    Briefcase,
    Compass,
    Car,
    HeartPulse,
    Utensils,
    Tag,
} from 'lucide-vue-next';
import AppLayout from '@/Layouts/AppLayout.vue';
import { useLocale } from '@/composables/useLocale';

const props = defineProps({
    region: { type: String, default: 'US' },
    seo: { type: Object, default: () => ({}) },
    categories: { type: Array, default: () => [] },
    calculators: { type: Array, default: () => [] },
});

const { isUK } = useLocale(props.region);
const routePrefix = computed(() => (props.region === 'UK' ? '/uk' : ''));
const query = ref('');

const iconMap = {
    home: Home,
    'trending-up': TrendingUp,
    'credit-card': CreditCard,
    'bar-chart-3': BarChart3,
    zap: Zap,
    percent: Percent,
    wallet: Wallet,
    clock: Clock,
    trophy: Trophy,
    calendar: Calendar,
    landmark: Landmark,
    receipt: Receipt,
    briefcase: Briefcase,
    compass: Compass,
    car: Car,
    'heart-pulse': HeartPulse,
    utensils: Utensils,
    tag: Tag,
};

const filteredCalculators = computed(() => {
    const q = query.value.trim().toLowerCase();
    if (!q) return props.calculators;
    return props.calculators.filter(
        (c) =>
            c.name.toLowerCase().includes(q) ||
            c.short_description.toLowerCase().includes(q) ||
            (c.keywords || []).some((k) => k.toLowerCase().includes(q))
    );
});

const calcsInCat = (catId) => filteredCalculators.value.filter((c) => c.category === catId);

const quickTags = ['Mortgage', 'Auto Loan', 'BMI', 'Tip', 'Discount', 'Stripe Fee', 'UK VAT', 'Salary'];
</script>

<template>
    <Head>
        <title>{{ seo.title }}</title>
        <meta name="description" :content="seo.description" />
    </Head>

    <AppLayout>
        <!-- Hero Section -->
        <section class="relative overflow-hidden rounded-3xl border border-slate-200 dark:border-slate-800 bg-gradient-to-br from-white via-brand-50/40 to-slate-50 dark:from-slate-900 dark:via-brand-950/30 dark:to-slate-950 px-6 py-12 sm:px-10 sm:py-16 text-center shadow-xs">
            <div class="mx-auto max-w-3xl">
                <div class="inline-flex items-center gap-2 rounded-full border border-brand-200 dark:border-brand-800 bg-white/80 dark:bg-slate-900/80 px-3.5 py-1 text-xs font-semibold text-brand-700 dark:text-brand-300 mb-5">
                    <span>{{ props.region === 'UK' ? '🇬🇧 UK Edition (GBP £ · DD/MM/YYYY)' : '🇺🇸 US & UK Ready · 100% Free & Private' }}</span>
                </div>

                <h1 class="text-3xl sm:text-5xl font-extrabold tracking-tight text-slate-900 dark:text-white leading-tight">
                    {{ props.region === 'UK'
                        ? 'Smart Financial & Tax Calculators Built for the UK'
                        : 'Fast, Free Calculators for Finance, Tax & Everyday Math' }}
                </h1>

                <p class="mt-4 text-base sm:text-lg text-slate-600 dark:text-slate-300 max-w-2xl mx-auto">
                    {{ props.region === 'UK'
                        ? 'Estimate mortgage repayments, UK VAT (20%/5%), Stripe UK fees, hourly to annual salary (£), and compound ISA growth instantaneously in your browser.'
                        : 'Plan mortgages, compound investments, freelance payment fees, VAT/GST, hourly wages, and everyday calculations — zero sign-ups, zero server delays.' }}
                </p>

                <!-- Quick Search Box -->
                <div class="mt-8 mx-auto max-w-xl relative">
                    <Search class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 h-5 w-5 text-slate-400" />
                    <input
                        v-model="query"
                        type="search"
                        placeholder="Search mortgage, Stripe fee, VAT, salary, age…"
                        aria-label="Search all calculators"
                        class="w-full rounded-2xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 py-3.5 pl-12 pr-4 text-base text-slate-900 dark:text-white shadow-sm focus:border-brand-500 focus:outline-none focus:ring-4 focus:ring-brand-500/15"
                    />
                </div>

                <!-- Quick Suggestion Pills -->
                <div class="mt-4 flex flex-wrap items-center justify-center gap-2">
                    <button
                        v-for="tag in quickTags"
                        :key="tag"
                        type="button"
                        @click="query = query === tag ? '' : tag"
                        :class="[
                            'rounded-full px-3 py-1 text-xs font-medium transition cursor-pointer',
                            query === tag
                                ? 'bg-brand-600 text-white'
                                : 'bg-white/90 dark:bg-slate-800 border border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:border-brand-400',
                        ]"
                    >
                        {{ tag }}
                    </button>
                </div>
            </div>
        </section>

        <!-- Categorized Calculator Grid -->
        <div class="mt-12 space-y-12">
            <template v-if="filteredCalculators.length">
                <section v-for="cat in categories" :key="cat.id" v-show="calcsInCat(cat.id).length > 0" class="space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 border-b border-slate-200 dark:border-slate-800 pb-3">
                        <div class="flex items-center gap-3">
                            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-brand-50 dark:bg-brand-900/40 text-brand-600 dark:text-brand-400">
                                <component :is="iconMap[cat.icon] || Landmark" class="h-5 w-5" />
                            </span>
                            <div>
                                <h2 class="text-xl font-bold tracking-tight text-slate-900 dark:text-white">
                                    {{ cat.name }}
                                </h2>
                                <p class="text-xs sm:text-sm text-slate-500 dark:text-slate-400">
                                    {{ cat.description }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
                        <Link
                            v-for="calc in calcsInCat(cat.id)"
                            :key="calc.slug"
                            :href="`${routePrefix}/calculators/${calc.slug}`"
                            class="group flex flex-col justify-between rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5 shadow-xs transition hover:-translate-y-0.5 hover:border-brand-400 dark:hover:border-brand-600 hover:shadow-md"
                        >
                            <div>
                                <div class="flex items-start justify-between gap-2">
                                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-slate-100 dark:bg-slate-800 text-brand-600 dark:text-brand-400 group-hover:bg-brand-600 group-hover:text-white transition">
                                        <component :is="iconMap[calc.icon] || Landmark" class="h-5 w-5" />
                                    </span>
                                    <span
                                        v-if="calc.badge"
                                        class="rounded-full bg-brand-50 dark:bg-brand-900/40 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wide text-brand-700 dark:text-brand-300"
                                    >
                                        {{ calc.badge }}
                                    </span>
                                </div>

                                <h3 class="mt-4 text-base font-bold text-slate-900 dark:text-white group-hover:text-brand-600 dark:group-hover:text-brand-400 transition">
                                    {{ calc.name }}
                                </h3>
                                <p class="mt-1.5 text-sm leading-relaxed text-slate-500 dark:text-slate-400">
                                    {{ isUK ? (calc.uk_short_description || calc.short_description) : calc.short_description }}
                                </p>
                            </div>

                            <div class="mt-4 flex items-center gap-1.5 text-xs font-semibold text-brand-600 dark:text-brand-400">
                                <span>Launch calculator</span>
                                <ArrowRight class="h-3.5 w-3.5 transition-transform group-hover:translate-x-1" />
                            </div>
                        </Link>
                    </div>
                </section>
            </template>

            <div v-else class="rounded-2xl border border-dashed border-slate-300 dark:border-slate-700 p-12 text-center">
                <p class="text-base font-semibold text-slate-700 dark:text-slate-200">
                    No calculators found for "{{ query }}"
                </p>
                <button
                    type="button"
                    @click="query = ''"
                    class="mt-3 text-sm font-semibold text-brand-600 dark:text-brand-400 hover:underline cursor-pointer"
                >
                    Clear search filter
                </button>
            </div>
        </div>

        <!-- Why Use Our Free Calculators Section -->
        <section class="mt-16 rounded-3xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-8 sm:p-10 shadow-xs">
            <div class="max-w-2xl mb-8">
                <h2 class="text-2xl font-extrabold tracking-tight text-slate-900 dark:text-white">
                    Why Use SmartCalcTech’s Free Calculators?
                </h2>
                <p class="mt-2 text-sm sm:text-base text-slate-600 dark:text-slate-300">
                    Designed for speed, clarity, and everyday accuracy across the United States, United Kingdom, and worldwide.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="space-y-2">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-brand-50 dark:bg-brand-900/40 text-brand-600 dark:text-brand-400">
                        <Zap class="h-5 w-5" />
                    </div>
                    <h3 class="font-bold text-slate-900 dark:text-white">Instant Results</h3>
                    <p class="text-sm text-slate-500 dark:text-slate-400 leading-relaxed">
                        Every slider and input recalculates locally in under a millisecond with zero page reloads or API calls.
                    </p>
                </div>

                <div class="space-y-2">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 dark:bg-emerald-900/30 text-emerald-600 dark:text-emerald-400">
                        <ShieldCheck class="h-5 w-5" />
                    </div>
                    <h3 class="font-bold text-slate-900 dark:text-white">100% Private</h3>
                    <p class="text-sm text-slate-500 dark:text-slate-400 leading-relaxed">
                        Your salary, mortgage, and invoice figures never leave your browser — no accounts or databases required.
                    </p>
                </div>

                <div class="space-y-2">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 dark:bg-amber-900/30 text-amber-600 dark:text-amber-400">
                        <Globe class="h-5 w-5" />
                    </div>
                    <h3 class="font-bold text-slate-900 dark:text-white">US, UK &amp; Global Ready</h3>
                    <p class="text-sm text-slate-500 dark:text-slate-400 leading-relaxed">
                        Switch effortlessly between USD ($), GBP (£), AUD, EUR, INR, and MM/DD/YYYY or DD/MM/YYYY formats.
                    </p>
                </div>

                <div class="space-y-2">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-violet-50 dark:bg-violet-900/30 text-violet-600 dark:text-violet-400">
                        <Smartphone class="h-5 w-5" />
                    </div>
                    <h3 class="font-bold text-slate-900 dark:text-white">Mobile-First &amp; Accessible</h3>
                    <p class="text-sm text-slate-500 dark:text-slate-400 leading-relaxed">
                        Responsive layouts, dark/light mode, tabular numerals, and full keyboard accessibility on every device.
                    </p>
                </div>
            </div>
        </section>
    </AppLayout>
</template>
