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
    X,
    Filter,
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
const activeCategory = ref('all');
const showSearchResults = ref(false);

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

const categoryTabs = computed(() => [
    { id: 'all', label: 'All Calculators', icon: Home },
    { id: 'finance', label: 'Finance & Mortgage', icon: Landmark },
    { id: 'freelance', label: 'Freelance & Tax', icon: Receipt },
    { id: 'salary', label: 'Salary & Work', icon: Briefcase },
    { id: 'everyday', label: 'Everyday & Tech', icon: Compass },
]);

const filteredCalculators = computed(() => {
    const q = query.value.trim().toLowerCase();
    let calcs = props.calculators;
    
    if (activeCategory.value !== 'all') {
        calcs = calcs.filter(c => c.category === activeCategory.value);
    }
    
    if (!q) return calcs;
    
    return calcs.filter(
        (c) =>
            c.name.toLowerCase().includes(q) ||
            c.short_description.toLowerCase().includes(q) ||
            (c.uk_short_description || '').toLowerCase().includes(q) ||
            (c.keywords || []).some((k) => k.toLowerCase().includes(q))
    );
});

const calcsInCat = (catId) => filteredCalculators.value.filter((c) => c.category === catId);

const quickTags = ['Mortgage', 'No Tax on Tips', 'No Tax on Overtime', 'Auto Loan', 'BMI', 'Tip', 'Stripe Fee', 'UK VAT', 'Salary', 'SDLT', 'Freelance Tax'];
</script>

<template>
    <Head>
        <title>{{ seo.title }}</title>
        <meta name="description" :content="seo.description" />
    </Head>

    <AppLayout>
        <!-- Editorial Hero Section -->
        <section class="border-b border-[#E5E7EB] dark:border-neutral-800 pb-10 sm:pb-12 pt-2 sm:pt-4">
            <div class="max-w-3xl">
                <h1 class="font-serif text-3xl sm:text-4xl md:text-[2.75rem] font-semibold tracking-tight text-[#1A1D21] dark:text-white leading-[1.15]">
                    {{ props.region === 'UK'
                        ? 'Smart Financial & Tax Calculators Built for the UK'
                        : 'Fast, Free Calculators for Finance, Tax & Everyday Math' }}
                </h1>

                <p class="mt-4 text-base sm:text-[17px] text-[#5B6470] dark:text-neutral-300 leading-relaxed max-w-2xl">
                    {{ props.region === 'UK'
                        ? 'Estimate mortgage repayments, UK VAT (20%/5%), Stripe UK fees, hourly to annual salary (£), and compound ISA growth instantaneously in your browser.'
                        : 'Plan mortgages, compound investments, freelance payment fees, VAT/GST, hourly wages, and everyday calculations — zero sign-ups, zero server delays.' }}
                </p>

                <!-- Search Bar -->
                <div class="mt-7 max-w-xl">
                    <div class="relative">
                        <div class="absolute left-3.5 top-1/2 -translate-y-1/2 z-10 pointer-events-none">
                            <Search class="h-4 w-4 text-[#5B6470]" />
                        </div>
                        <input
                            v-model="query"
                            type="search"
                            placeholder="Search mortgage, Stripe fee, VAT, salary, age…"
                            aria-label="Search all calculators"
                            @focus="showSearchResults = true"
                            @blur="setTimeout(() => showSearchResults = false, 200)"
                            class="w-full rounded-md border border-[#E5E7EB] dark:border-neutral-700 bg-white dark:bg-neutral-900 py-3 pl-10 pr-10 text-base text-[#1A1D21] dark:text-neutral-100 placeholder:text-[#5B6470] focus:border-brand-600 focus:outline-none min-h-[48px]"
                        />
                        <button
                            v-if="query"
                            @click="query = ''"
                            class="absolute right-3 top-1/2 -translate-y-1/2 p-1.5 rounded hover:bg-[#F8F9FA] dark:hover:bg-neutral-800"
                            aria-label="Clear search"
                        >
                            <X class="h-4 w-4 text-[#5B6470]" />
                        </button>
                    </div>
                </div>

                <!-- Restrained Underline Category Tabs -->
                <div class="mt-6 flex flex-wrap gap-x-5 gap-y-2 border-b border-[#E5E7EB] dark:border-neutral-800" role="tablist" aria-label="Calculator categories">
                    <button
                        v-for="tab in categoryTabs"
                        :key="tab.id"
                        type="button"
                        role="tab"
                        :aria-selected="activeCategory === tab.id"
                        @click="activeCategory = tab.id; query = ''"
                        :class="[
                            'pb-3 text-sm font-medium cursor-pointer border-b-2 -mb-px min-h-[44px] flex items-center whitespace-nowrap',
                            activeCategory === tab.id
                                ? 'border-brand-600 text-brand-600 dark:border-brand-400 dark:text-brand-400 font-semibold'
                                : 'border-transparent text-[#5B6470] dark:text-neutral-400 hover:text-[#1A1D21] dark:hover:text-white',
                        ]"
                    >
                        {{ tab.label }}
                    </button>
                </div>

                <!-- Subtle Quick Links -->
                <div class="mt-4 flex flex-wrap items-center gap-x-4 gap-y-1.5 text-xs text-[#5B6470] dark:text-neutral-400">
                    <span class="font-medium text-[#1A1D21] dark:text-neutral-300">Common:</span>
                    <button
                        v-for="tag in quickTags.slice(0, 7)"
                        :key="tag"
                        type="button"
                        @click="query = query === tag ? '' : tag"
                        :class="[
                            'cursor-pointer hover:text-brand-600 dark:hover:text-brand-400 underline-offset-4',
                            query === tag ? 'text-brand-600 dark:text-brand-400 underline font-semibold' : 'hover:underline',
                        ]"
                    >
                        {{ tag }}
                    </button>
                </div>
            </div>
        </section>

        <!-- Categorized Calculator Directory -->
        <div class="mt-10 sm:mt-12 space-y-12">
            <template v-if="filteredCalculators.length">
                <section v-for="cat in categories" :key="cat.id" v-show="calcsInCat(cat.id).length > 0" class="space-y-5">
                    <div class="border-b border-[#E5E7EB] dark:border-neutral-800 pb-2.5 flex flex-col sm:flex-row sm:items-baseline justify-between gap-1">
                        <h2 class="font-serif text-xl sm:text-2xl font-semibold tracking-tight text-[#1A1D21] dark:text-white">
                            {{ cat.name }}
                        </h2>
                        <p class="text-sm text-[#5B6470] dark:text-neutral-400">
                            {{ cat.description }}
                        </p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-px bg-[#E5E7EB] dark:bg-neutral-800 border border-[#E5E7EB] dark:border-neutral-800 rounded-lg overflow-hidden">
                        <Link
                            v-for="calc in calcsInCat(cat.id)"
                            :key="calc.slug"
                            :href="`${routePrefix}/calculators/${calc.slug}`"
                            class="group flex flex-col justify-between bg-white dark:bg-neutral-900 p-5 sm:p-6 hover:bg-[#F8F9FA] dark:hover:bg-neutral-800/70"
                        >
                            <div>
                                <div class="flex items-start justify-between gap-3">
                                    <h3 class="font-serif text-lg font-semibold text-[#1A1D21] dark:text-white group-hover:text-brand-600 dark:group-hover:text-brand-400 leading-snug">
                                        {{ calc.name }}
                                    </h3>
                                    <component :is="iconMap[calc.icon] || Landmark" class="h-4 w-4 shrink-0 text-[#5B6470] group-hover:text-brand-600 dark:group-hover:text-brand-400 mt-1" />
                                </div>
                                <p class="mt-2 text-sm leading-relaxed text-[#5B6470] dark:text-neutral-400">
                                    {{ isUK ? (calc.uk_short_description || calc.short_description) : calc.short_description }}
                                </p>
                            </div>

                            <div class="mt-4 inline-flex items-center gap-1 text-xs font-semibold text-brand-600 dark:text-brand-400">
                                <span>Open calculator</span>
                                <ArrowRight class="h-3.5 w-3.5" />
                            </div>
                        </Link>
                    </div>
                </section>
            </template>

            <div v-else class="rounded-lg border border-[#E5E7EB] dark:border-neutral-800 bg-white dark:bg-neutral-900 p-10 text-center">
                <p class="text-base font-medium text-[#1A1D21] dark:text-neutral-200">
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

        <!-- Featured Editorial Guides (Clean Publication List) -->
        <section v-if="$page.props.featuredGuides && $page.props.featuredGuides.length" class="mt-14 sm:mt-16 pt-10 border-t border-[#E5E7EB] dark:border-neutral-800">
            <div class="flex flex-col sm:flex-row sm:items-baseline justify-between gap-2 mb-6">
                <div>
                    <h2 class="font-serif text-2xl font-semibold tracking-tight text-[#1A1D21] dark:text-white">
                        Guides &amp; Formula Walkthroughs
                    </h2>
                    <p class="mt-1 text-sm text-[#5B6470] dark:text-neutral-400">
                        In-depth articles explaining mortgages, taxes, freelance fees, salaries, and investing math with real examples.
                    </p>
                </div>
                <Link
                    href="/guides"
                    class="inline-flex items-center gap-1 text-sm font-semibold text-brand-600 dark:text-brand-400 hover:underline shrink-0"
                >
                    <span>View all guides</span>
                    <ArrowRight class="h-4 w-4" />
                </Link>
            </div>

            <div class="divide-y divide-[#E5E7EB] dark:divide-neutral-800 border-t border-b border-[#E5E7EB] dark:border-neutral-800 bg-white dark:bg-neutral-900">
                <Link
                    v-for="guide in $page.props.featuredGuides"
                    :key="guide.slug"
                    :href="`/guides/${guide.slug}`"
                    class="group flex flex-col sm:flex-row sm:items-baseline justify-between gap-2 px-4 sm:px-6 py-4 sm:py-5 hover:bg-[#F8F9FA] dark:hover:bg-neutral-800/60"
                >
                    <div class="max-w-2xl">
                        <h3 class="font-serif text-lg font-semibold text-[#1A1D21] dark:text-white group-hover:text-brand-600 dark:group-hover:text-brand-400 leading-snug">
                            {{ guide.title }}
                        </h3>
                        <p class="mt-1 text-sm text-[#5B6470] dark:text-neutral-400 leading-relaxed">
                            {{ guide.excerpt }}
                        </p>
                    </div>
                    <div class="flex items-center gap-3 text-xs text-[#5B6470] dark:text-neutral-400 shrink-0 whitespace-nowrap">
                        <span>{{ guide.category_label }}</span>
                        <span>·</span>
                        <span>{{ guide.read_time }}</span>
                    </div>
                </Link>
            </div>
        </section>

        <!-- Why Use Our Free Calculators Section -->
        <section class="mt-14 sm:mt-16 pt-10 border-t border-[#E5E7EB] dark:border-neutral-800">
            <div class="max-w-2xl mb-8">
                <h2 class="font-serif text-2xl font-semibold tracking-tight text-[#1A1D21] dark:text-white">
                    Why Use SmartCalcTech's Free Calculators?
                </h2>
                <p class="mt-2 text-sm sm:text-base text-[#5B6470] dark:text-neutral-300">
                    Designed for speed, clarity, and everyday accuracy across the United States, United Kingdom, and worldwide.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="space-y-2">
                    <Zap class="h-5 w-5 text-brand-600 dark:text-brand-400" />
                    <h3 class="font-serif text-base font-semibold text-[#1A1D21] dark:text-white">Instant Results</h3>
                    <p class="text-sm text-[#5B6470] dark:text-neutral-400 leading-relaxed">
                        Every slider and input recalculates locally in under a millisecond with zero page reloads or API calls.
                    </p>
                </div>

                <div class="space-y-2">
                    <ShieldCheck class="h-5 w-5 text-brand-600 dark:text-brand-400" />
                    <h3 class="font-serif text-base font-semibold text-[#1A1D21] dark:text-white">100% Private</h3>
                    <p class="text-sm text-[#5B6470] dark:text-neutral-400 leading-relaxed">
                        Your salary, mortgage, and invoice figures never leave your browser — no accounts or databases required.
                    </p>
                </div>

                <div class="space-y-2">
                    <Globe class="h-5 w-5 text-brand-600 dark:text-brand-400" />
                    <h3 class="font-serif text-base font-semibold text-[#1A1D21] dark:text-white">US, UK &amp; Global Ready</h3>
                    <p class="text-sm text-[#5B6470] dark:text-neutral-400 leading-relaxed">
                        Switch effortlessly between USD ($), GBP (£), AUD, EUR, INR, and MM/DD/YYYY or DD/MM/YYYY formats.
                    </p>
                </div>

                <div class="space-y-2">
                    <Smartphone class="h-5 w-5 text-brand-600 dark:text-brand-400" />
                    <h3 class="font-serif text-base font-semibold text-[#1A1D21] dark:text-white">Mobile-First &amp; Accessible</h3>
                    <p class="text-sm text-[#5B6470] dark:text-neutral-400 leading-relaxed">
                        Responsive layouts, dark/light mode, tabular numerals, and full keyboard accessibility on every device.
                    </p>
                </div>
            </div>
        </section>
    </AppLayout>
</template>