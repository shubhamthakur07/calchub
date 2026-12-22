<script setup>
import { Head } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

defineProps({ seo: Object });
</script>

<template>
    <Head>
        <title>{{ seo?.title || 'Privacy Policy — SmartCalcTech' }}</title>
        <meta name="description" :content="seo?.description" />
    </Head>

    <AppLayout :show-top-ad="false">
        <article class="mx-auto max-w-3xl rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 sm:p-10 space-y-6 text-sm sm:text-base leading-relaxed text-slate-600 dark:text-slate-300">
            <header class="border-b border-slate-200 dark:border-slate-800 pb-5">
                <span class="text-xs font-bold uppercase tracking-wider text-brand-600 dark:text-brand-400">Legal</span>
                <h1 class="mt-1 text-3xl font-extrabold tracking-tight text-slate-900 dark:text-white">
                    Privacy Policy
                </h1>
                <p class="mt-1 text-xs text-slate-500">Last updated: December 2026 · smartcalctech.com</p>
            </header>

            <section class="space-y-2">
                <h2 class="text-lg font-bold text-slate-900 dark:text-white">1. Zero-Storage Client-Side Calculations</h2>
                <p>
                    SmartCalcTech (<code>https://smartcalctech.com</code>) runs every financial, tax, health, salary, and utility calculation 100% locally inside your web browser using JavaScript. Numbers you enter — such as mortgage prices, salaries, invoice amounts, or dates of birth — are <strong>never transmitted to, stored on, or logged by our servers</strong>.
                </p>
            </section>

            <section class="space-y-2">
                <h2 class="text-lg font-bold text-slate-900 dark:text-white">2. Local Preferences &amp; Cookies</h2>
                <p>
                    To improve your experience, we store minimal non-personal preferences in your browser’s <code>localStorage</code>: your chosen color theme (light or dark mode), region (US, UK, or Global), and default display currency. You can clear these anytime through your browser settings.
                </p>
            </section>

            <section class="space-y-2">
                <h2 class="text-lg font-bold text-slate-900 dark:text-white">3. Google AdSense &amp; Third-Party Advertising</h2>
                <p>
                    SmartCalcTech may display advertisements served by third-party vendors, including Google AdSense, to keep all calculators free to use. Third-party vendors use cookies (including the DoubleClick/Google advertising cookie) to serve ads based on a user’s prior visits to this website or other websites on the internet.
                </p>
                <p>
                    Users may opt out of personalized advertising by visiting Google’s Ads Settings at <code>https://adssettings.google.com</code> or via <code>https://www.aboutads.info</code>.
                </p>
            </section>

            <section class="space-y-2">
                <h2 class="text-lg font-bold text-slate-900 dark:text-white">4. UK GDPR &amp; EU GDPR Rights</h2>
                <p>
                    If you visit SmartCalcTech from the United Kingdom or European Economic Area (EEA), you have rights under the UK GDPR and EU GDPR regarding your personal data, including the right to access, rectify, erase, or restrict processing of personal data, and the right to withdraw consent for non-essential advertising cookies via our consent prompt when enabled in production.
                </p>
            </section>

            <section class="space-y-2">
                <h2 class="text-lg font-bold text-slate-900 dark:text-white">5. California Privacy Notice (CCPA / CPRA)</h2>
                <p>
                    California residents have the right to request disclosure of any personal information collected, request deletion, and opt out of the sale or sharing of personal information for cross-context behavioral advertising. Because SmartCalcTech does not operate user accounts or store calculator inputs, we do not sell personal financial data.
                </p>
            </section>

            <section class="space-y-2">
                <h2 class="text-lg font-bold text-slate-900 dark:text-white">6. Contact</h2>
                <p>
                    For any privacy-related questions, please email <a href="mailto:contact@smartcalctech.com" class="font-semibold text-brand-600 dark:text-brand-400 hover:underline">contact@smartcalctech.com</a> or reach out through our Contact page.
                </p>
            </section>
        </article>
    </AppLayout>
</template>
