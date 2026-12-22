<script setup>
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import { AlertTriangle } from 'lucide-vue-next';

defineProps({ seo: Object });
</script>

<template>
    <Head>
        <title>{{ seo?.title || 'Disclaimer — SmartCalcTech' }}</title>
        <meta name="description" :content="seo?.description" />
    </Head>

    <AppLayout :show-top-ad="false">
        <article class="mx-auto max-w-3xl rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 sm:p-10 space-y-6 text-sm sm:text-base leading-relaxed text-slate-600 dark:text-slate-300">
            <header class="border-b border-slate-200 dark:border-slate-800 pb-5">
                <span class="inline-flex items-center gap-1.5 text-xs font-bold uppercase tracking-wider text-amber-600 dark:text-amber-400">
                    <AlertTriangle class="h-3.5 w-3.5" />
                    Legal Notice
                </span>
                <h1 class="mt-1 text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white">
                    Disclaimer
                </h1>
                <p class="mt-1 text-xs text-slate-500">Last updated: December 2026 · smartcalctech.com</p>
            </header>

            <section class="space-y-2">
                <h2 class="text-lg font-bold text-slate-900 dark:text-white">1. Educational &amp; Informational Purposes Only</h2>
                <p>
                    All calculators, formulas, estimates, charts, FAQs, and articles published on <strong>SmartCalcTech</strong> (<code>https://smartcalctech.com</code>) are provided strictly for <strong>general informational and educational purposes only</strong>. Nothing on this website constitutes professional financial, mortgage, investment, tax, legal, or medical advice.
                </p>
            </section>

            <section class="space-y-2">
                <h2 class="text-lg font-bold text-slate-900 dark:text-white">2. Financial, Mortgage &amp; Tax Estimates</h2>
                <p>
                    Loan repayments, mortgage quotes (including property taxes, insurance, and PMI), compound interest projections, salary conversions, VAT/GST calculations, and payment processor fees are illustrative estimates only. Actual lender offers, tax liabilities, closing costs, and payment gateway fees vary by jurisdiction, credit profile, and provider terms. Always consult a qualified financial advisor, CPA, tax professional, or FCA-regulated mortgage adviser before making financial decisions.
                </p>
            </section>

            <section class="space-y-2">
                <h2 class="text-lg font-bold text-slate-900 dark:text-white">3. Health, BMI &amp; Calorie Estimates</h2>
                <p>
                    Results provided by our BMI &amp; Calorie / TDEE Calculator are based on standard population formulas (such as the Mifflin-St Jeor equation). They do not diagnose medical conditions, account for individual body composition or medical history, or replace guidance from a licensed physician or registered dietitian.
                </p>
            </section>

            <section class="space-y-2">
                <h2 class="text-lg font-bold text-slate-900 dark:text-white">4. Accuracy &amp; External Changes</h2>
                <p>
                    We make reasonable efforts to keep formulas, tax presets, and payment processing fees up to date. However, governments, lenders, and third-party services change rates and regulations without prior notice. SmartCalcTech makes no warranties regarding the completeness, reliability, or accuracy of any calculation output and shall not be held liable for any loss or damage resulting from the use of this website.
                </p>
            </section>

            <section class="space-y-2">
                <h2 class="text-lg font-bold text-slate-900 dark:text-white">5. Advertising Disclosure</h2>
                <p>
                    SmartCalcTech may display third-party advertisements (such as Google AdSense) to support free access to all calculators. Clicking external ads or third-party links takes you to websites beyond our control. For details, please review our
                    <Link href="/privacy-policy" class="font-semibold text-brand-600 dark:text-brand-400 hover:underline">Privacy Policy</Link>
                    and
                    <Link href="/terms" class="font-semibold text-brand-600 dark:text-brand-400 hover:underline">Terms of Service</Link>.
                </p>
            </section>

            <section class="space-y-2">
                <h2 class="text-lg font-bold text-slate-900 dark:text-white">6. Contact</h2>
                <p>
                    If you notice a formula error or outdated rate, please email us at
                    <a href="mailto:contact@smartcalctech.com" class="font-semibold text-brand-600 dark:text-brand-400 hover:underline">contact@smartcalctech.com</a>
                    or use our <Link href="/contact" class="font-semibold text-brand-600 dark:text-brand-400 hover:underline">Contact page</Link>.
                </p>
            </section>
        </article>
    </AppLayout>
</template>
