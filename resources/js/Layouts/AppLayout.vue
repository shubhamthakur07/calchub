<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue';
import { Link, usePage, router } from '@inertiajs/vue3';
import {
    Calculator,
    ChevronDown,
    Search,
    Sun,
    Moon,
    Menu,
    X,
    Globe,
    ArrowRight,
} from 'lucide-vue-next';
import { useLocale } from '@/composables/useLocale';
import { useTheme } from '@/composables/useTheme';
import AdSlot from '@/Components/AdSlot.vue';
import BuyMeACoffeeButton from '@/Components/BuyMeACoffeeButton.vue';

const props = defineProps({
    showTopAd: { type: Boolean, default: true },
});

const page = usePage();
const site = computed(() => page.props.site || {});
const routeRegion = computed(() => page.props.region || site.value.routeRegion || 'US');
const routePrefix = computed(() => (routeRegion.value === 'UK' ? '/uk' : ''));

const {
    region,
    currency,
    currencies,
    regions,
    setRegion,
    setCurrency,
} = useLocale(routeRegion.value);

const { isDark, toggleTheme } = useTheme();

const mobileMenuOpen = ref(false);
const activeDropdown = ref(null);
const searchQuery = ref('');
const searchFocused = ref(false);
const searchInputRef = ref(null);

const categories = computed(() => site.value.categories || []);
const allCalcs = computed(() => site.value.navCalculators || []);

const calcsByCategory = (catId) => allCalcs.value.filter((c) => c.category === catId);

const searchResults = computed(() => {
    const q = searchQuery.value.trim().toLowerCase();
    if (!q) return [];
    return allCalcs.value
        .filter(
            (c) =>
                c.name.toLowerCase().includes(q) ||
                c.short_description.toLowerCase().includes(q) ||
                (c.keywords || []).some((k) => k.toLowerCase().includes(q))
        )
        .slice(0, 6);
});

const handleRegionChange = (next) => {
    setRegion(next, true);
    const currentPath = page.url.split('?')[0];
    if (next === 'UK' && !currentPath.startsWith('/uk')) {
        if (currentPath === '/' || currentPath.startsWith('/calculators/')) {
            router.visit(currentPath === '/' ? '/uk' : `/uk${currentPath}`, { preserveScroll: true });
        }
    } else if (next !== 'UK' && currentPath.startsWith('/uk')) {
        const stripped = currentPath.replace(/^\/uk/, '') || '/';
        router.visit(stripped, { preserveScroll: true });
    }
};

const handleKeydown = (e) => {
    if (e.key === '/' && document.activeElement?.tagName !== 'INPUT' && document.activeElement?.tagName !== 'TEXTAREA') {
        e.preventDefault();
        searchInputRef.value?.focus();
    } else if (e.key === 'Escape') {
        activeDropdown.value = null;
        searchFocused.value = false;
        mobileMenuOpen.value = false;
    }
};

const closeMenus = () => {
    activeDropdown.value = null;
    searchFocused.value = false;
};

onMounted(() => {
    window.addEventListener('keydown', handleKeydown);
});
onUnmounted(() => {
    window.removeEventListener('keydown', handleKeydown);
});
</script>

<template>
    <div class="min-h-screen flex flex-col bg-[#F8F9FA] dark:bg-neutral-950 text-[#1A1D21] dark:text-neutral-100">
        <!-- Sticky Top Navbar -->
        <header class="sticky top-0 z-40 border-b border-[#E5E7EB] dark:border-neutral-800 bg-white dark:bg-neutral-950">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex h-16 items-center justify-between gap-3">
                    <!-- Brand -->
                    <Link
                        :href="routePrefix || '/'"
                        class="flex items-center gap-2.5 shrink-0 font-serif font-semibold text-lg sm:text-xl tracking-tight text-[#1A1D21] dark:text-white"
                    >
                        <span class="flex h-8 w-8 items-center justify-center rounded-md bg-brand-600 text-white">
                            <Calculator class="h-4 w-4" />
                        </span>
                        <span>
                            SmartCalc<span class="text-brand-600 dark:text-brand-400">Tech</span>
                            <span
                                v-if="routeRegion === 'UK'"
                                class="ml-1.5 font-sans rounded border border-[#E5E7EB] dark:border-neutral-700 px-1.5 py-0.5 text-[10px] font-semibold uppercase tracking-wide text-[#5B6470] dark:text-neutral-300"
                            >
                                UK
                            </span>
                        </span>
                    </Link>

                    <!-- Desktop Category Dropdowns -->
                    <nav class="hidden lg:flex items-center gap-1" aria-label="Main Categories">
                        <div
                            v-for="cat in categories"
                            :key="cat.id"
                            class="relative"
                            @mouseenter="activeDropdown = cat.id"
                            @mouseleave="activeDropdown = null"
                        >
                            <button
                                type="button"
                                @click="activeDropdown = activeDropdown === cat.id ? null : cat.id"
                                class="inline-flex items-center gap-1 rounded-md px-3 py-2 text-sm font-medium text-[#1A1D21] dark:text-neutral-200 hover:text-brand-600 dark:hover:text-brand-400 cursor-pointer"
                                :aria-expanded="activeDropdown === cat.id"
                            >
                                <span>{{ cat.short_name }}</span>
                                <ChevronDown class="h-3.5 w-3.5 text-[#5B6470]" />
                            </button>

                            <div
                                v-show="activeDropdown === cat.id"
                                class="absolute left-0 top-full pt-1 w-72 z-50"
                            >
                                <div class="rounded-lg border border-[#E5E7EB] dark:border-neutral-800 bg-white dark:bg-neutral-900 p-2 shadow-sm">
                                    <div class="px-3 py-1.5 text-[11px] font-semibold uppercase tracking-wider text-[#5B6470] dark:text-neutral-400">
                                        {{ cat.name }}
                                    </div>
                                    <Link
                                        v-for="calc in calcsByCategory(cat.id)"
                                        :key="calc.slug"
                                        :href="`${routePrefix}/calculators/${calc.slug}`"
                                        @click="closeMenus"
                                        class="flex flex-col rounded-md px-3 py-2 hover:bg-[#F8F9FA] dark:hover:bg-neutral-800"
                                    >
                                        <span class="text-sm font-semibold text-[#1A1D21] dark:text-white flex items-center justify-between gap-2">
                                            {{ calc.name }}
                                        </span>
                                        <span class="mt-0.5 text-xs text-[#5B6470] dark:text-neutral-400 line-clamp-1">
                                            {{ calc.short_description }}
                                        </span>
                                    </Link>
                                </div>
                            </div>
                        </div>

                        <Link
                            href="/guides"
                            :class="[
                                'inline-flex items-center rounded-md px-3 py-2 text-sm font-medium',
                                page.url.startsWith('/guides')
                                    ? 'text-brand-600 dark:text-brand-400 underline underline-offset-4 decoration-2'
                                    : 'text-[#1A1D21] dark:text-neutral-200 hover:text-brand-600 dark:hover:text-brand-400',
                            ]"
                        >
                            Guides
                        </Link>
                    </nav>

                    <!-- Right Controls: Search, Region, Currency, Theme -->
                    <div class="flex items-center gap-2">
                        <!-- Search Bar -->
                        <div class="relative hidden md:block w-48 xl:w-56">
                            <Search class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-[#5B6470]" />
                            <input
                                ref="searchInputRef"
                                v-model="searchQuery"
                                type="search"
                                placeholder="Search tools… (/)"
                                aria-label="Search calculators"
                                @focus="searchFocused = true"
                                @blur="setTimeout(() => (searchFocused = false), 150)"
                                class="w-full rounded-md border border-[#E5E7EB] dark:border-neutral-700 bg-[#F8F9FA] dark:bg-neutral-900 py-1.5 pl-9 pr-3 text-sm text-[#1A1D21] dark:text-neutral-100 placeholder:text-[#5B6470] focus:border-brand-600 focus:bg-white dark:focus:bg-neutral-900 focus:outline-none"
                            />
                            <div
                                v-if="searchFocused && searchQuery.trim()"
                                class="absolute right-0 top-full mt-2 w-80 rounded-lg border border-[#E5E7EB] dark:border-neutral-800 bg-white dark:bg-neutral-900 p-2 shadow-sm z-50"
                            >
                                <template v-if="searchResults.length">
                                    <Link
                                        v-for="item in searchResults"
                                        :key="item.slug"
                                        :href="`${routePrefix}/calculators/${item.slug}`"
                                        class="flex items-center justify-between gap-3 rounded-md px-3 py-2 text-sm hover:bg-[#F8F9FA] dark:hover:bg-neutral-800"
                                    >
                                        <div class="min-w-0">
                                            <div class="font-semibold text-[#1A1D21] dark:text-white truncate">{{ item.name }}</div>
                                            <div class="text-xs text-[#5B6470] dark:text-neutral-400 truncate">{{ item.category_label }}</div>
                                        </div>
                                        <ArrowRight class="h-3.5 w-3.5 shrink-0 text-[#5B6470]" />
                                    </Link>
                                </template>
                                <div v-else class="px-3 py-3 text-sm text-[#5B6470] dark:text-neutral-400 text-center">
                                    No calculators match "{{ searchQuery }}"
                                </div>
                            </div>
                        </div>

                        <!-- Region Switcher -->
                        <select
                            :value="region"
                            @change="handleRegionChange($event.target.value)"
                            aria-label="Select region"
                            class="hidden sm:block rounded-md border border-[#E5E7EB] dark:border-neutral-700 bg-white dark:bg-neutral-900 px-2 py-1.5 text-xs font-medium text-[#1A1D21] dark:text-neutral-200 focus:border-brand-600 focus:outline-none cursor-pointer"
                        >
                            <option v-for="r in Object.values(regions)" :key="r.code" :value="r.code">
                                {{ r.short }}
                            </option>
                        </select>

                        <!-- Currency Switcher -->
                        <select
                            :value="currency"
                            @change="setCurrency($event.target.value)"
                            aria-label="Select currency"
                            class="rounded-md border border-[#E5E7EB] dark:border-neutral-700 bg-white dark:bg-neutral-900 px-2 py-1.5 text-xs font-medium text-[#1A1D21] dark:text-neutral-200 focus:border-brand-600 focus:outline-none cursor-pointer min-h-[36px]"
                        >
                            <option v-for="c in Object.values(currencies)" :key="c.code" :value="c.code">
                                {{ c.symbol }} {{ c.code }}
                            </option>
                        </select>

                        <!-- Theme Toggle -->
                        <button
                            type="button"
                            @click="toggleTheme"
                            :aria-label="isDark ? 'Switch to light mode' : 'Switch to dark mode'"
                            class="flex h-9 w-9 items-center justify-center rounded-md border border-[#E5E7EB] dark:border-neutral-700 bg-white dark:bg-neutral-900 text-[#5B6470] dark:text-neutral-300 hover:text-[#1A1D21] dark:hover:text-white cursor-pointer"
                        >
                            <Sun v-if="isDark" class="h-4 w-4" />
                            <Moon v-else class="h-4 w-4" />
                        </button>

                        <!-- Mobile Menu Button -->
                        <button
                            type="button"
                            @click="mobileMenuOpen = !mobileMenuOpen"
                            aria-label="Toggle navigation menu"
                            class="flex lg:hidden h-11 w-11 items-center justify-center rounded-md border border-[#E5E7EB] dark:border-neutral-700 bg-white dark:bg-neutral-900 text-[#1A1D21] dark:text-neutral-200"
                        >
                            <X v-if="mobileMenuOpen" class="h-5 w-5" />
                            <Menu v-else class="h-5 w-5" />
                        </button>
                    </div>
                </div>
            </div>

            <!-- Mobile Drawer -->
            <div
                v-show="mobileMenuOpen"
                class="lg:hidden border-t border-[#E5E7EB] dark:border-neutral-800 bg-white dark:bg-neutral-950 px-4 py-4 space-y-4 max-h-[80vh] overflow-y-auto"
            >
                <div class="relative">
                    <Search class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-[#5B6470]" />
                    <input
                        v-model="searchQuery"
                        type="search"
                        placeholder="Search calculators…"
                        class="w-full rounded-md border border-[#E5E7EB] dark:border-neutral-700 bg-[#F8F9FA] dark:bg-neutral-900 py-3 pl-9 pr-3 text-base"
                    />
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <Globe class="h-4 w-4 text-[#5B6470] shrink-0" />
                    <button
                        v-for="r in Object.values(regions)"
                        :key="r.code"
                        type="button"
                        @click="handleRegionChange(r.code)"
                        :class="[
                            'rounded-md px-3 py-1.5 text-xs font-medium cursor-pointer min-h-[44px] border',
                            region === r.code
                                ? 'bg-brand-600 border-brand-600 text-white'
                                : 'bg-white dark:bg-neutral-900 border-[#E5E7EB] dark:border-neutral-700 text-[#1A1D21] dark:text-neutral-200',
                        ]"
                    >
                        {{ r.short }}
                    </button>
                </div>

                <div class="border-t border-[#E5E7EB] dark:border-neutral-800 pt-3">
                    <Link
                        href="/guides"
                        @click="mobileMenuOpen = false"
                        class="rounded-md px-3 py-2.5 text-sm font-semibold text-brand-600 dark:text-brand-400 hover:bg-[#F8F9FA] dark:hover:bg-neutral-900 min-h-[44px] flex items-center"
                    >
                        Guides &amp; Tutorials
                    </Link>
                </div>

                <div v-for="cat in categories" :key="cat.id" class="space-y-0.5">
                    <div class="text-xs font-semibold uppercase tracking-wider text-[#5B6470] dark:text-neutral-400 px-3 pt-2 pb-1">
                        {{ cat.name }}
                    </div>
                    <Link
                        v-for="calc in (searchQuery.trim() ? searchResults.filter(s => s.category === cat.id) : calcsByCategory(cat.id))"
                        :key="calc.slug"
                        :href="`${routePrefix}/calculators/${calc.slug}`"
                        @click="mobileMenuOpen = false"
                        class="rounded-md px-3 py-2.5 text-sm text-[#1A1D21] dark:text-neutral-200 hover:bg-[#F8F9FA] dark:hover:bg-neutral-900 min-h-[44px] flex items-center"
                    >
                        {{ calc.name }}
                    </Link>
                </div>
            </div>
        </header>

        <!-- Top Banner AdSense Slot (CLS-safe, separated from controls) -->
        <div v-if="showTopAd" class="mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8 pt-4">
            <AdSlot variant="banner" label="Sponsored · Top Banner Ad Slot" />
        </div>

        <!-- Main Page Content -->
        <main class="flex-1 mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8 py-6 sm:py-10">
            <slot />
        </main>

        <!-- Clean Editorial Footer -->
        <footer class="mt-auto border-t border-[#E5E7EB] dark:border-neutral-800 bg-white dark:bg-neutral-950">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-12 sm:py-14">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-10">
                    <!-- Brand Col -->
                    <div class="space-y-3">
                        <Link :href="routePrefix || '/'" class="flex items-center gap-2 font-serif font-semibold text-lg text-[#1A1D21] dark:text-white">
                            <span class="flex h-7 w-7 items-center justify-center rounded-md bg-brand-600 text-white">
                                <Calculator class="h-4 w-4" />
                            </span>
                            <span>SmartCalc<span class="text-brand-600 dark:text-brand-400">Tech</span></span>
                        </Link>
                        <p class="text-sm text-[#5B6470] dark:text-neutral-400 leading-relaxed max-w-xs">
                            Fast, browser-based calculators for US, UK, and global users. Your inputs stay on your device.
                        </p>
                        <div class="pt-1">
                            <label class="text-[11px] font-semibold uppercase tracking-wide text-[#5B6470] block mb-1.5">
                                Region
                            </label>
                            <div class="inline-flex rounded-md border border-[#E5E7EB] dark:border-neutral-700 p-0.5 bg-[#F8F9FA] dark:bg-neutral-900">
                                <button
                                    v-for="r in Object.values(regions)"
                                    :key="r.code"
                                    type="button"
                                    @click="handleRegionChange(r.code)"
                                    :class="[
                                        'rounded px-3 py-1.5 text-xs font-medium cursor-pointer min-h-[36px]',
                                        region === r.code
                                            ? 'bg-white dark:bg-neutral-800 text-[#1A1D21] dark:text-white border border-[#E5E7EB] dark:border-neutral-700'
                                            : 'text-[#5B6470] dark:text-neutral-400 hover:text-[#1A1D21] dark:hover:text-white',
                                    ]"
                                >
                                    {{ r.short }}
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Popular Calculators -->
                    <div>
                        <h3 class="font-sans text-xs font-semibold uppercase tracking-wider text-[#5B6470] dark:text-neutral-400 mb-3">
                            Finance &amp; Mortgage
                        </h3>
                        <ul class="space-y-2 text-sm">
                            <li v-for="c in calcsByCategory('finance')" :key="c.slug">
                                <Link
                                    :href="`${routePrefix}/calculators/${c.slug}`"
                                    class="text-[#1A1D21] dark:text-neutral-300 hover:text-brand-600 dark:hover:text-brand-400"
                                >
                                    {{ c.name }}
                                </Link>
                            </li>
                        </ul>
                    </div>

                    <!-- Freelance & Work -->
                    <div>
                        <h3 class="font-sans text-xs font-semibold uppercase tracking-wider text-[#5B6470] dark:text-neutral-400 mb-3">
                            Freelance, Tax &amp; Work
                        </h3>
                        <ul class="space-y-2 text-sm">
                            <li v-for="c in [...calcsByCategory('freelance'), ...calcsByCategory('salary')]" :key="c.slug">
                                <Link
                                    :href="`${routePrefix}/calculators/${c.slug}`"
                                    class="text-[#1A1D21] dark:text-neutral-300 hover:text-brand-600 dark:hover:text-brand-400"
                                >
                                    {{ c.name }}
                                </Link>
                            </li>
                        </ul>
                    </div>

                    <!-- Trust & Company -->
                    <div>
                        <h3 class="font-sans text-xs font-semibold uppercase tracking-wider text-[#5B6470] dark:text-neutral-400 mb-3">
                            Company &amp; Legal
                        </h3>
                        <ul class="space-y-2 text-sm">
                            <li>
                                <Link href="/guides" class="text-[#1A1D21] dark:text-neutral-300 hover:text-brand-600 dark:hover:text-brand-400">
                                    Guides &amp; Articles
                                </Link>
                            </li>
                            <li>
                                <Link href="/about" class="text-[#1A1D21] dark:text-neutral-300 hover:text-brand-600 dark:hover:text-brand-400">
                                    About Us
                                </Link>
                            </li>
                            <li>
                                <Link href="/contact" class="text-[#1A1D21] dark:text-neutral-300 hover:text-brand-600 dark:hover:text-brand-400">
                                    Contact
                                </Link>
                            </li>
                            <li>
                                <Link href="/privacy-policy" class="text-[#1A1D21] dark:text-neutral-300 hover:text-brand-600 dark:hover:text-brand-400">
                                    Privacy Policy
                                </Link>
                            </li>
                            <li>
                                <Link href="/terms" class="text-[#1A1D21] dark:text-neutral-300 hover:text-brand-600 dark:hover:text-brand-400">
                                    Terms of Service
                                </Link>
                            </li>
                            <li>
                                <Link href="/disclaimer" class="text-[#1A1D21] dark:text-neutral-300 hover:text-brand-600 dark:hover:text-brand-400">
                                    Disclaimer
                                </Link>
                            </li>
                            <li class="pt-3 border-t border-[#E5E7EB] dark:border-neutral-800">
                                <Link :href="routeRegion === 'UK' ? '/' : '/uk'" class="text-xs font-semibold text-brand-600 dark:text-brand-400 hover:underline">
                                    {{ routeRegion === 'UK' ? 'Switch to US Edition (USD)' : 'Visit UK Edition (GBP)' }}
                                </Link>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="mt-10 pt-6 border-t border-[#E5E7EB] dark:border-neutral-800 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-3 text-xs text-[#5B6470] dark:text-neutral-400">
                    <p>© {{ new Date().getFullYear() }} SmartCalcTech (smartcalctech.com). Calculations run locally in your browser.</p>
                    <div class="flex flex-wrap items-center gap-3">
                        <BuyMeACoffeeButton variant="button" />
                        <p>
                            For informational purposes only — not financial, legal, or tax advice.
                        </p>
                    </div>
                </div>
            </div>
        </footer>
    </div>
</template>
