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
    <div class="min-h-screen flex flex-col bg-slate-50 dark:bg-slate-950 text-slate-900 dark:text-slate-100">
        <!-- Sticky Top Navbar -->
        <header class="sticky top-0 z-40 border-b border-slate-200/80 dark:border-slate-800/80 bg-white/95 dark:bg-slate-950/90 backdrop-blur-md">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="flex h-16 items-center justify-between gap-3">
                    <!-- Brand -->
                    <Link
                        :href="routePrefix || '/'"
                        class="flex items-center gap-2.5 shrink-0 font-extrabold text-lg tracking-tight text-slate-900 dark:text-white"
                    >
                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-brand-600 text-white shadow-sm">
                            <Calculator class="h-5 w-5" />
                        </span>
                        <span>
                            SmartCalc<span class="text-brand-600 dark:text-brand-400">Tech</span>
                            <span
                                v-if="routeRegion === 'UK'"
                                class="ml-1.5 rounded-md bg-slate-100 dark:bg-slate-800 px-1.5 py-0.5 text-[10px] font-bold uppercase tracking-wide text-slate-600 dark:text-slate-300"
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
                                class="inline-flex items-center gap-1 rounded-lg px-3 py-2 text-sm font-medium text-slate-700 dark:text-slate-200 transition hover:bg-slate-100 dark:hover:bg-slate-800 cursor-pointer"
                                :aria-expanded="activeDropdown === cat.id"
                            >
                                <span>{{ cat.short_name }}</span>
                                <ChevronDown class="h-3.5 w-3.5 text-slate-400" />
                            </button>

                            <div
                                v-show="activeDropdown === cat.id"
                                class="absolute left-0 top-full pt-1 w-72 z-50"
                            >
                                <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-2 shadow-xl">
                                    <div class="px-3 py-1.5 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                                        {{ cat.name }}
                                    </div>
                                    <Link
                                        v-for="calc in calcsByCategory(cat.id)"
                                        :key="calc.slug"
                                        :href="`${routePrefix}/calculators/${calc.slug}`"
                                        @click="closeMenus"
                                        class="flex flex-col rounded-xl px-3 py-2.5 transition hover:bg-slate-100 dark:hover:bg-slate-800"
                                    >
                                        <span class="text-sm font-semibold text-slate-900 dark:text-white flex items-center justify-between gap-2">
                                            {{ calc.name }}
                                            <span
                                                v-if="calc.badge"
                                                class="rounded-full bg-brand-50 dark:bg-brand-900/40 px-2 py-0.5 text-[10px] font-semibold text-brand-700 dark:text-brand-300"
                                            >
                                                {{ calc.badge }}
                                            </span>
                                        </span>
                                        <span class="mt-0.5 text-xs text-slate-500 dark:text-slate-400 line-clamp-1">
                                            {{ calc.short_description }}
                                        </span>
                                    </Link>
                                </div>
                            </div>
                        </div>

                        <Link
                            href="/guides"
                            :class="[
                                'inline-flex items-center rounded-lg px-3 py-2 text-sm font-medium transition',
                                page.url.startsWith('/guides')
                                    ? 'bg-brand-50 dark:bg-brand-900/40 text-brand-700 dark:text-brand-300 font-semibold'
                                    : 'text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800',
                            ]"
                        >
                            Guides
                        </Link>
                    </nav>

                    <!-- Right Controls: Search, Region, Currency, Theme -->
                    <div class="flex items-center gap-2">
                        <!-- Search Bar -->
                        <div class="relative hidden md:block w-48 xl:w-60">
                            <Search class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-400" />
                            <input
                                ref="searchInputRef"
                                v-model="searchQuery"
                                type="search"
                                placeholder="Search tools… (/)"
                                aria-label="Search calculators"
                                @focus="searchFocused = true"
                                @blur="setTimeout(() => (searchFocused = false), 150)"
                                class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-slate-100/80 dark:bg-slate-900 py-1.5 pl-9 pr-3 text-sm text-slate-900 dark:text-slate-100 placeholder:text-slate-400 focus:border-brand-500 focus:bg-white dark:focus:bg-slate-900 focus:outline-none focus:ring-2 focus:ring-brand-500/20"
                            />
                            <div
                                v-if="searchFocused && searchQuery.trim()"
                                class="absolute right-0 top-full mt-2 w-80 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-2 shadow-xl z-50"
                            >
                                <template v-if="searchResults.length">
                                    <Link
                                        v-for="item in searchResults"
                                        :key="item.slug"
                                        :href="`${routePrefix}/calculators/${item.slug}`"
                                        class="flex items-center justify-between gap-3 rounded-xl px-3 py-2 text-sm hover:bg-slate-100 dark:hover:bg-slate-800 transition"
                                    >
                                        <div class="min-w-0">
                                            <div class="font-semibold text-slate-900 dark:text-white truncate">{{ item.name }}</div>
                                            <div class="text-xs text-slate-500 dark:text-slate-400 truncate">{{ item.category_label }}</div>
                                        </div>
                                        <ArrowRight class="h-3.5 w-3.5 shrink-0 text-slate-400" />
                                    </Link>
                                </template>
                                <div v-else class="px-3 py-3 text-sm text-slate-500 dark:text-slate-400 text-center">
                                    No calculators match "{{ searchQuery }}"
                                </div>
                            </div>
                        </div>

                        <!-- Region Switcher -->
                        <select
                            :value="region"
                            @change="handleRegionChange($event.target.value)"
                            aria-label="Select region"
                            class="hidden sm:block rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 px-2 py-1.5 text-xs font-semibold text-slate-700 dark:text-slate-200 focus:border-brand-500 focus:outline-none cursor-pointer"
                        >
                            <option v-for="r in Object.values(regions)" :key="r.code" :value="r.code">
                                {{ r.flag }} {{ r.short }}
                            </option>
                        </select>

                        <!-- Currency Switcher -->
                        <select
                            :value="currency"
                            @change="setCurrency($event.target.value)"
                            aria-label="Select currency"
                            class="rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 px-2 py-1.5 text-xs font-semibold text-slate-700 dark:text-slate-200 focus:border-brand-500 focus:outline-none cursor-pointer"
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
                            class="flex h-9 w-9 items-center justify-center rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 transition hover:bg-slate-100 dark:hover:bg-slate-800 cursor-pointer"
                        >
                            <Sun v-if="isDark" class="h-4 w-4 text-amber-400" />
                            <Moon v-else class="h-4 w-4" />
                        </button>

                        <!-- Mobile Menu Button -->
                        <button
                            type="button"
                            @click="mobileMenuOpen = !mobileMenuOpen"
                            aria-label="Toggle navigation menu"
                            class="flex lg:hidden h-11 w-11 items-center justify-center rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-700 dark:text-slate-200"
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
                class="lg:hidden border-t border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-950 px-4 py-4 space-y-4 max-h-[80vh] overflow-y-auto"
            >
                <div class="relative">
                    <Search class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-400" />
                    <input
                        v-model="searchQuery"
                        type="search"
                        placeholder="Search calculators…"
                        class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 py-3 pl-9 pr-3 text-base font-medium"
                    />
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <Globe class="h-4 w-4 text-slate-400 shrink-0" />
                    <button
                        v-for="r in Object.values(regions)"
                        :key="r.code"
                        type="button"
                        @click="handleRegionChange(r.code)"
                        :class="[
                            'rounded-lg px-3 py-1.5 text-xs font-semibold transition cursor-pointer min-h-[44px]',
                            region === r.code
                                ? 'bg-brand-600 text-white'
                                : 'bg-slate-100 dark:bg-slate-800 text-slate-700 dark:text-slate-300',
                        ]"
                    >
                        {{ r.flag }} {{ r.short }}
                    </button>
                </div>

                <div class="border-t border-slate-100 dark:border-slate-800 pt-3">
                    <Link
                        href="/guides"
                        @click="mobileMenuOpen = false"
                        class="block rounded-xl px-3 py-2.5 text-sm font-semibold text-brand-600 dark:text-brand-400 hover:bg-slate-100 dark:hover:bg-slate-800 min-h-[44px] flex items-center"
                    >
                        Guides &amp; Tutorials
                    </Link>
                </div>

                <div v-for="cat in categories" :key="cat.id" class="space-y-1">
                    <div class="text-xs font-bold uppercase tracking-wider text-slate-400 px-2 pt-2">
                        {{ cat.name }}
                    </div>
                    <Link
                        v-for="calc in (searchQuery.trim() ? searchResults.filter(s => s.category === cat.id) : calcsByCategory(cat.id))"
                        :key="calc.slug"
                        :href="`${routePrefix}/calculators/${calc.slug}`"
                        @click="mobileMenuOpen = false"
                        class="block rounded-xl px-3 py-2.5 text-sm font-medium text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800 min-h-[44px] flex items-center"
                    >
                        {{ calc.name }}
                    </Link>
                </div>
            </div>
        </header>

        <!-- Top Banner AdSense Placeholder (CLS-safe) -->
        <div v-if="showTopAd" class="mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8 pt-4">
            <AdSlot variant="banner" label="Sponsored · Top Banner Ad Slot" />
        </div>

        <!-- Main Page Content -->
        <main class="flex-1 mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8 py-6 sm:py-8">
            <slot />
        </main>

        <!-- Clean Footer -->
        <footer class="mt-auto border-t border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900/60">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-10 sm:py-12">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                    <!-- Brand Col -->
                    <div class="space-y-3">
                        <Link :href="routePrefix || '/'" class="flex items-center gap-2 font-extrabold text-lg text-slate-900 dark:text-white">
                            <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-brand-600 text-white">
                                <Calculator class="h-4 w-4" />
                            </span>
                            <span>SmartCalc<span class="text-brand-600 dark:text-brand-400">Tech</span></span>
                        </Link>
                        <p class="text-sm text-slate-500 dark:text-slate-400 leading-relaxed">
                            Fast, accurate, 100% browser-based calculators built for US, UK, and global users. Your inputs never leave your device.
                        </p>
                        <!-- Subtle Region Selector in Footer -->
                        <div class="pt-1">
                            <label class="text-[11px] font-semibold uppercase tracking-wide text-slate-400 block mb-1.5">
                                Region &amp; Format
                            </label>
                            <div class="inline-flex rounded-xl border border-slate-200 dark:border-slate-700 p-0.5 bg-slate-100 dark:bg-slate-800">
                                <button
                                    v-for="r in Object.values(regions)"
                                    :key="r.code"
                                    type="button"
                                    @click="handleRegionChange(r.code)"
                                    :class="[
                                        'rounded-lg px-3 py-1.5 text-xs font-semibold transition cursor-pointer min-h-[44px]',
                                        region === r.code
                                            ? 'bg-white dark:bg-slate-900 text-slate-900 dark:text-white shadow-xs'
                                            : 'text-slate-500 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white',
                                    ]"
                                >
                                    {{ r.flag }} {{ r.short }}
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Popular Calculators -->
                    <div>
                        <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">
                            Finance &amp; Mortgage
                        </h3>
                        <ul class="space-y-2 text-sm">
                            <li v-for="c in calcsByCategory('finance')" :key="c.slug">
                                <Link
                                    :href="`${routePrefix}/calculators/${c.slug}`"
                                    class="text-slate-600 dark:text-slate-300 hover:text-brand-600 dark:hover:text-brand-400 transition"
                                >
                                    {{ c.name }}
                                </Link>
                            </li>
                        </ul>
                    </div>

                    <!-- Freelance & Work -->
                    <div>
                        <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">
                            Freelance, Tax &amp; Work
                        </h3>
                        <ul class="space-y-2 text-sm">
                            <li v-for="c in [...calcsByCategory('freelance'), ...calcsByCategory('salary')]" :key="c.slug">
                                <Link
                                    :href="`${routePrefix}/calculators/${c.slug}`"
                                    class="text-slate-600 dark:text-slate-300 hover:text-brand-600 dark:hover:text-brand-400 transition"
                                >
                                    {{ c.name }}
                                </Link>
                            </li>
                        </ul>
                    </div>

                    <!-- Trust & Company -->
                    <div>
                        <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400 mb-3">
                            Company &amp; Legal
                        </h3>
                        <ul class="space-y-2 text-sm">
                            <li>
                                <Link href="/guides" class="text-slate-600 dark:text-slate-300 hover:text-brand-600 dark:hover:text-brand-400 transition">
                                    Guides &amp; Articles
                                </Link>
                            </li>
                            <li>
                                <Link href="/about" class="text-slate-600 dark:text-slate-300 hover:text-brand-600 dark:hover:text-brand-400 transition">
                                    About Us
                                </Link>
                            </li>
                            <li>
                                <Link href="/contact" class="text-slate-600 dark:text-slate-300 hover:text-brand-600 dark:hover:text-brand-400 transition">
                                    Contact
                                </Link>
                            </li>
                            <li>
                                <Link href="/privacy-policy" class="text-slate-600 dark:text-slate-300 hover:text-brand-600 dark:hover:text-brand-400 transition">
                                    Privacy Policy
                                </Link>
                            </li>
                            <li>
                                <Link href="/terms" class="text-slate-600 dark:text-slate-300 hover:text-brand-600 dark:hover:text-brand-400 transition">
                                    Terms of Service
                                </Link>
                            </li>
                            <li>
                                <Link href="/disclaimer" class="text-slate-600 dark:text-slate-300 hover:text-brand-600 dark:hover:text-brand-400 transition">
                                    Disclaimer
                                </Link>
                            </li>
                            <li class="pt-2 border-t border-slate-100 dark:border-slate-800">
                                <Link :href="routeRegion === 'UK' ? '/' : '/uk'" class="text-xs font-semibold text-brand-600 dark:text-brand-400 hover:underline">
                                    {{ routeRegion === 'UK' ? 'Switch to US Edition (USD $)' : 'Visit UK Edition (GBP £)' }}
                                </Link>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="mt-8 pt-6 border-t border-slate-200 dark:border-slate-800 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-500 dark:text-slate-400">
                    <p>© {{ new Date().getFullYear() }} SmartCalcTech (smartcalctech.com). All rights reserved. Calculations run 100% locally in your browser.</p>
                    <div class="flex flex-wrap items-center justify-center sm:justify-end gap-3">
                        <BuyMeACoffeeButton variant="button" />
                        <p class="text-center sm:text-right">
                            For informational purposes only — not financial, legal, or tax advice.
                        </p>
                    </div>
                </div>
            </div>
        </footer>
    </div>
</template>
