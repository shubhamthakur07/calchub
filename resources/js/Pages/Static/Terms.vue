<script setup>
import { Head } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

defineProps({ seo: Object });
</script>

<template>
    <Head>
        <title>{{ seo?.title || 'Terms of Service — SmartCalcTech' }}</title>
        <meta name="description" :content="seo?.description" />
    </Head>

    <AppLayout :show-top-ad="false">
        <article class="mx-auto max-w-3xl rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 sm:p-10 space-y-6 text-sm sm:text-base leading-relaxed text-slate-600 dark:text-slate-300">
            <header class="border-b border-slate-200 dark:border-slate-800 pb-5">
                <span class="text-xs font-bold uppercase tracking-wider text-brand-600 dark:text-brand-400">Legal</span>
                <h1 class="mt-1 text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white">
                    Terms of Service
                </h1>
                <p class="mt-1 text-xs text-slate-500">Last updated: December 2026 · smartcalctech.com</p>
            </header>

            <section class="space-y-2">
                <h2 class="text-lg font-bold text-slate-900 dark:text-white">1. Acceptance of Terms</h2>
                <p>
                    By accessing and using SmartCalcTech (<code>https://smartcalctech.com</code>), you accept and agree to be bound by these Terms of Service. If you do not agree with any part of these terms, please discontinue use of the website.
                </p>
            </section>

            <section class="space-y-2">
                <h2 class="text-lg font-bold text-slate-900 dark:text-white">2. Informational Purpose Only (No Financial Advice)</h2>
                <p>
                    All calculators, formulas, worked examples, and guides on SmartCalcTech are provided strictly for <strong>educational and informational purposes</strong>. Nothing on this site constitutes financial, mortgage, investment, medical, legal, or tax advice. Always verify critical figures with a qualified financial advisor, certified public accountant (CPA), FCA-regulated mortgage adviser, or official lender statement.
                </p>
            </section>

            <section class="space-y-2">
                <h2 class="text-lg font-bold text-slate-900 dark:text-white">3. Accuracy &amp; External Rates</h2>
                <p>
                    While we strive to keep all formulas and preset rates (such as Stripe processing fees, VAT/GST rates, and Razorpay charges) accurate and up to date, third-party payment providers and tax authorities change rates without notice. You are encouraged to verify or override preset values with your current official rate.
                </p>
            </section>

            <section class="space-y-2">
                <h2 class="text-lg font-bold text-slate-900 dark:text-white">4. Limitation of Liability</h2>
                <p>
                    SmartCalcTech is provided "as is" without warranties of any kind. Under no circumstances shall SmartCalcTech or its contributors be liable for any direct, indirect, incidental, or consequential loss arising from reliance on calculations or content displayed on this site.
                </p>
            </section>

            <section class="space-y-2">
                <h2 class="text-lg font-bold text-slate-900 dark:text-white">5. Intellectual Property</h2>
                <p>
                    Original editorial guides, interface design, and source code on SmartCalcTech remain the property of their respective owners. You may freely use the calculators for personal or business calculations and copy result summaries.
                </p>
            </section>
        </article>
    </AppLayout>
</template>
