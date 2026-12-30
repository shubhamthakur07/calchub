<script setup>
import { ref, computed } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import { BookOpen, Clock, ArrowRight, Search } from 'lucide-vue-next';
import AppLayout from '@/Layouts/AppLayout.vue';

const props = defineProps({
    seo: { type: Object, required: true },
    categories: { type: Array, required: true },
    guides: { type: Array, required: true },
});

const selectedCategory = ref('all');
const query = ref('');

const filteredGuides = computed(() => {
    const q = query.value.trim().toLowerCase();
    return props.guides.filter((g) => {
        const matchCat = selectedCategory.value === 'all' || g.category === selectedCategory.value;
        const matchQ =
            !q ||
            g.title.toLowerCase().includes(q) ||
            g.excerpt.toLowerCase().includes(q) ||
            g.category_label.toLowerCase().includes(q);
        return matchCat && matchQ;
    });
});
</script>

<template>
    <Head :title="seo.title" />

    <AppLayout>
        <div class="space-y-8">
            <!-- Hero -->
            <section class="rounded-3xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 sm:p-10 shadow-xs">
                <div class="max-w-3xl space-y-4">
                    <div class="inline-flex items-center gap-2 rounded-full bg-brand-50 dark:bg-brand-900/40 px-3 py-1 text-xs font-semibold text-brand-700 dark:text-brand-300">
                        <BookOpen class="h-3.5 w-3.5" />
                        <span>Editorial Guides &amp; Formula Walkthroughs</span>
                    </div>
                    <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-slate-900 dark:text-white">
                        Learn the Math Behind Smarter Financial Decisions
                    </h1>
                    <p class="text-base sm:text-lg text-slate-600 dark:text-slate-300 leading-relaxed">
                        Plain-English guides written for US, UK, and global readers — covering mortgages, Stamp Duty, compound interest, freelance fees, VAT/GST, salaries, and nutrition math with real worked examples.
                    </p>
                </div>
            </section>

            <!-- Filter & Search -->
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="flex flex-wrap items-center gap-2">
                    <button
                        v-for="cat in categories"
                        :key="cat.id"
                        type="button"
                        @click="selectedCategory = cat.id"
                        :class="[
                            'rounded-full px-4 py-2 text-xs sm:text-sm font-semibold transition cursor-pointer min-h-[40px]',
                            selectedCategory === cat.id
                                ? 'bg-slate-900 dark:bg-white text-white dark:text-slate-900 shadow-xs'
                                : 'bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 border border-slate-200 dark:border-slate-800 hover:bg-slate-100 dark:hover:bg-slate-800',
                        ]"
                    >
                        {{ cat.name }}
                    </button>
                </div>

                <div class="relative w-full md:w-72">
                    <Search class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-400" />
                    <input
                        v-model="query"
                        type="search"
                        placeholder="Search guides…"
                        class="w-full rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-900 py-2.5 pl-10 pr-4 text-sm text-slate-900 dark:text-slate-100 placeholder:text-slate-400 focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20"
                    />
                </div>
            </div>

            <!-- Guides Grid -->
            <div v-if="filteredGuides.length" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                <Link
                    v-for="guide in filteredGuides"
                    :key="guide.slug"
                    :href="`/guides/${guide.slug}`"
                    class="group flex flex-col justify-between rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 shadow-xs transition hover:-translate-y-0.5 hover:border-brand-400 dark:hover:border-brand-600 hover:shadow-md"
                >
                    <div class="space-y-3">
                        <div class="flex items-center justify-between gap-2">
                            <span class="rounded-full bg-brand-50 dark:bg-brand-900/40 px-2.5 py-1 text-[11px] font-semibold text-brand-700 dark:text-brand-300">
                                {{ guide.category_label }}
                            </span>
                            <span class="inline-flex items-center gap-1 text-xs text-slate-500 dark:text-slate-400">
                                <Clock class="h-3.5 w-3.5" />
                                {{ guide.read_time }}
                            </span>
                        </div>

                        <h2 class="text-lg font-bold leading-snug text-slate-900 dark:text-white group-hover:text-brand-600 dark:group-hover:text-brand-400 transition">
                            {{ guide.title }}
                        </h2>

                        <p class="text-sm leading-relaxed text-slate-600 dark:text-slate-300">
                            {{ guide.excerpt }}
                        </p>
                    </div>

                    <div class="mt-5 pt-4 border-t border-slate-100 dark:border-slate-800 flex items-center justify-between text-xs font-semibold">
                        <span class="text-slate-400">Updated {{ guide.updated_at }}</span>
                        <span class="inline-flex items-center gap-1 text-brand-600 dark:text-brand-400">
                            Read guide
                            <ArrowRight class="h-3.5 w-3.5 transition-transform group-hover:translate-x-0.5" />
                        </span>
                    </div>
                </Link>
            </div>

            <div v-else class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-10 text-center">
                <p class="text-base font-semibold text-slate-900 dark:text-white">No guides matched "{{ query }}"</p>
                <button
                    type="button"
                    @click="query = ''; selectedCategory = 'all'"
                    class="mt-4 rounded-xl bg-brand-600 px-4 py-2 text-xs font-semibold text-white hover:bg-brand-700 cursor-pointer"
                >
                    Show All Guides
                </button>
            </div>
        </div>
    </AppLayout>
</template>
