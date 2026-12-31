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
        <div class="max-w-5xl mx-auto space-y-10">
            <!-- Editorial Header -->
            <header class="border-b border-[#E5E7EB] dark:border-neutral-800 pb-8 pt-2">
                <h1 class="font-serif text-3xl sm:text-4xl font-semibold tracking-tight text-[#1A1D21] dark:text-white leading-tight">
                    Guides &amp; Formula Walkthroughs
                </h1>
                <p class="mt-3 text-base sm:text-[17px] text-[#5B6470] dark:text-neutral-300 leading-relaxed max-w-2xl">
                    Plain-English guides written for US, UK, and global readers — covering mortgages, Stamp Duty, compound interest, freelance fees, VAT/GST, salaries, and nutrition math with real worked examples.
                </p>

                <!-- Search & Underline Category Tabs -->
                <div class="mt-7 flex flex-col md:flex-row md:items-end justify-between gap-5">
                    <div class="flex flex-wrap items-center gap-x-5 gap-y-2 border-b border-[#E5E7EB] dark:border-neutral-800 md:border-b-0">
                        <button
                            v-for="cat in categories"
                            :key="cat.id"
                            type="button"
                            @click="selectedCategory = cat.id"
                            :class="[
                                'pb-2.5 text-sm font-medium cursor-pointer border-b-2 -mb-px min-h-[44px] flex items-center whitespace-nowrap',
                                selectedCategory === cat.id
                                    ? 'border-brand-600 text-brand-600 dark:border-brand-400 dark:text-brand-400 font-semibold'
                                    : 'border-transparent text-[#5B6470] dark:text-neutral-400 hover:text-[#1A1D21] dark:hover:text-white',
                            ]"
                        >
                            {{ cat.name }}
                        </button>
                    </div>

                    <div class="relative w-full md:w-64">
                        <Search class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-[#5B6470]" />
                        <input
                            v-model="query"
                            type="search"
                            placeholder="Search guides…"
                            class="w-full rounded-md border border-[#E5E7EB] dark:border-neutral-700 bg-white dark:bg-neutral-900 py-2.5 pl-9 pr-3 text-sm text-[#1A1D21] dark:text-neutral-100 placeholder:text-[#5B6470] focus:border-brand-600 focus:outline-none min-h-[44px]"
                        />
                    </div>
                </div>
            </header>

            <!-- Publication-Style Guide List -->
            <div v-if="filteredGuides.length" class="divide-y divide-[#E5E7EB] dark:divide-neutral-800 border-b border-[#E5E7EB] dark:border-neutral-800">
                <Link
                    v-for="guide in filteredGuides"
                    :key="guide.slug"
                    :href="`/guides/${guide.slug}`"
                    class="group flex flex-col sm:flex-row sm:items-start justify-between gap-3 py-6 hover:bg-white dark:hover:bg-neutral-900/60 sm:px-4 sm:-mx-4 rounded-md"
                >
                    <div class="max-w-2xl space-y-1.5">
                        <div class="flex flex-wrap items-center gap-2 text-xs text-[#5B6470] dark:text-neutral-400">
                            <span class="font-medium text-brand-600 dark:text-brand-400">{{ guide.category_label }}</span>
                            <span>·</span>
                            <span>{{ guide.read_time }}</span>
                            <span>·</span>
                            <span>Updated {{ guide.updated_at }}</span>
                        </div>

                        <h2 class="font-serif text-xl sm:text-2xl font-semibold leading-snug text-[#1A1D21] dark:text-white group-hover:text-brand-600 dark:group-hover:text-brand-400">
                            {{ guide.title }}
                        </h2>

                        <p class="text-[15px] leading-relaxed text-[#5B6470] dark:text-neutral-300">
                            {{ guide.excerpt }}
                        </p>
                    </div>

                    <span class="inline-flex items-center gap-1 text-xs font-semibold text-brand-600 dark:text-brand-400 shrink-0 sm:mt-6 whitespace-nowrap">
                        Read guide
                        <ArrowRight class="h-3.5 w-3.5" />
                    </span>
                </Link>
            </div>

            <div v-else class="rounded-lg border border-[#E5E7EB] dark:border-neutral-800 bg-white dark:bg-neutral-900 p-10 text-center">
                <p class="text-base font-medium text-[#1A1D21] dark:text-white">No guides matched "{{ query }}"</p>
                <button
                    type="button"
                    @click="query = ''; selectedCategory = 'all'"
                    class="mt-4 rounded-md bg-brand-600 px-4 py-2 text-xs font-semibold text-white hover:bg-brand-700 cursor-pointer min-h-[40px]"
                >
                    Show All Guides
                </button>
            </div>
        </div>
    </AppLayout>
</template>
