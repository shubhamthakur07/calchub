<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import { ShieldCheck, Zap, Globe, CheckCircle2 } from 'lucide-vue-next';

defineProps({ seo: Object });
</script>

<template>
    <Head>
        <title>{{ seo?.title || 'About SmartCalcTech' }}</title>
        <meta name="description" :content="seo?.description" />
    </Head>

    <AppLayout :show-top-ad="false">
        <div class="mx-auto max-w-3xl space-y-8">
            <header class="space-y-2">
                <span class="text-xs font-bold uppercase tracking-wider text-brand-600 dark:text-brand-400">About Us</span>
                <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-slate-900 dark:text-white">
                    Fast, Transparent Calculators Built for Everyday Decisions
                </h1>
                <p class="text-base text-slate-600 dark:text-slate-300 leading-relaxed">
                    SmartCalcTech (smartcalctech.com) was built with a simple conviction: everyday financial, tax, health, freelance, and utility calculators should be instantaneous, clutter-free, and genuinely private.
                </p>
            </header>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5 space-y-2">
                    <Zap class="h-5 w-5 text-brand-600 dark:text-brand-400" />
                    <h2 class="font-bold text-slate-900 dark:text-white">100% Client-Side</h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Every formula executes right in your browser with zero server round-trips.</p>
                </div>
                <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5 space-y-2">
                    <ShieldCheck class="h-5 w-5 text-emerald-600 dark:text-emerald-400" />
                    <h2 class="font-bold text-slate-900 dark:text-white">Zero Data Collection</h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400">We never store your mortgage amount, salary figures, or invoice details.</p>
                </div>
                <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5 space-y-2">
                    <Globe class="h-5 w-5 text-amber-600 dark:text-amber-400" />
                    <h2 class="font-bold text-slate-900 dark:text-white">US, UK &amp; Global</h2>
                    <p class="text-sm text-slate-500 dark:text-slate-400">Tailored defaults for USD ($), GBP (£), AUD, EUR, INR, and local date formats.</p>
                </div>
            </div>

            <article class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 sm:p-8 space-y-5 text-sm sm:text-base leading-relaxed text-slate-600 dark:text-slate-300">
                <h2 class="text-xl font-bold text-slate-900 dark:text-white">Our Editorial &amp; Accuracy Standards</h2>
                <p>
                    Every tool on SmartCalcTech publishes the exact mathematical formula used, along with step-by-step instructions and realistic worked examples for United States, United Kingdom, and Canada readers. We regularly review payment gateway rates (such as Stripe domestic fees), statutory tax presets (such as UK 20% VAT and Australia 10% GST), and sporting standards (such as ICC cricket Net Run Rate rules).
                </p>

                <ul class="space-y-2.5 pt-2">
                    <li class="flex items-start gap-2.5">
                        <CheckCircle2 class="h-5 w-5 shrink-0 text-emerald-500 mt-0.5" />
                        <span>Clear, transparent formulas displayed below every calculator.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <CheckCircle2 class="h-5 w-5 shrink-0 text-emerald-500 mt-0.5" />
                        <span>Safe input validation that prevents NaN, Infinity, or negative-value glitches.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <CheckCircle2 class="h-5 w-5 shrink-0 text-emerald-500 mt-0.5" />
                        <span>Accessible keyboard navigation, high-contrast typography, and Dark/Light modes.</span>
                    </li>
                </ul>

                <p class="pt-2">
                    Have a suggestion for a new calculator or spotted a regional rate update?
                    <Link href="/contact" class="font-semibold text-brand-600 dark:text-brand-400 hover:underline">
                        Reach out through our contact page
                    </Link>
                    — we read every message.
                </p>
            </article>
        </div>
    </AppLayout>
</template>
