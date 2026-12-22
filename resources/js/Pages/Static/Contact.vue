<script setup>
import { ref } from 'vue';
import { Head } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';
import { CheckCircle2, Mail, MessageSquare } from 'lucide-vue-next';

defineProps({ seo: Object });

const name = ref('');
const email = ref('');
const subject = ref('Calculator Suggestion');
const message = ref('');
const botcheck = ref(false);
const sending = ref(false);
const submitted = ref(false);
const error = ref('');

const WEB3FORMS_KEY = '973d155a-d24a-405b-b860-734c97a2a82b';

const handleSubmit = async () => {
    error.value = '';
    if (!name.value.trim() || !email.value.includes('@') || message.value.trim().length < 10) {
        error.value = 'Please fill in your name, a valid email address, and a message of at least 10 characters.';
        return;
    }

    if (botcheck.value) {
        submitted.value = true;
        return;
    }

    sending.value = true;
    try {
        const response = await fetch('https://api.web3forms.com/submit', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                Accept: 'application/json',
            },
            body: JSON.stringify({
                access_key: WEB3FORMS_KEY,
                from_name: 'SmartCalcTech Contact Form',
                subject: `[SmartCalcTech] ${subject.value}`,
                name: name.value.trim(),
                email: email.value.trim(),
                message: message.value.trim(),
                botcheck: botcheck.value ? 'true' : '',
            }),
        });

        const data = await response.json();
        if (response.ok && data.success) {
            submitted.value = true;
        } else {
            error.value = data.message || 'Unable to send your message right now. Please email us directly at contact@smartcalctech.com.';
        }
    } catch {
        error.value = 'Network error while sending your message. Please try again or email contact@smartcalctech.com.';
    } finally {
        sending.value = false;
    }
};
</script>

<template>
    <Head>
        <title>{{ seo?.title || 'Contact SmartCalcTech' }}</title>
        <meta name="description" :content="seo?.description" />
    </Head>

    <AppLayout :show-top-ad="false">
        <div class="mx-auto max-w-2xl space-y-8">
            <header class="space-y-2">
                <span class="text-xs font-bold uppercase tracking-wider text-brand-600 dark:text-brand-400">Contact Us</span>
                <h1 class="text-3xl sm:text-4xl font-extrabold tracking-tight text-slate-900 dark:text-white">
                    Get in Touch
                </h1>
                <p class="text-base text-slate-600 dark:text-slate-300">
                    Questions about a formula, regional tax rate update, or new calculator idea? Send us a note below.
                </p>
            </header>

            <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-6 sm:p-8 shadow-xs">
                <div v-if="submitted" class="text-center py-8 space-y-3">
                    <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-emerald-100 dark:bg-emerald-900/40 text-emerald-600 dark:text-emerald-400">
                        <CheckCircle2 class="h-6 w-6" />
                    </div>
                    <h2 class="text-xl font-bold text-slate-900 dark:text-white">Message Sent!</h2>
                    <p class="text-sm text-slate-600 dark:text-slate-300 max-w-md mx-auto">
                        Thank you, {{ name }}. Your message has been sent to our team and we will reply to <strong>{{ email }}</strong> shortly.
                    </p>
                    <button
                        type="button"
                        @click="submitted = false; name = ''; email = ''; message = '';"
                        class="mt-2 rounded-xl border border-slate-300 dark:border-slate-700 px-4 py-2 text-sm font-semibold hover:bg-slate-50 dark:hover:bg-slate-800 cursor-pointer"
                    >
                        Send Another Message
                    </button>
                </div>

                <form v-else @submit.prevent="handleSubmit" class="space-y-5">
                    <input v-model="botcheck" type="checkbox" name="botcheck" class="hidden" tabindex="-1" autocomplete="off" />
                    <div v-if="error" class="rounded-xl bg-rose-50 dark:bg-rose-950/40 border border-rose-200 dark:border-rose-800 px-4 py-3 text-sm text-rose-700 dark:text-rose-300">
                        {{ error }}
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label for="c-name" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Full Name</label>
                            <input
                                id="c-name"
                                v-model="name"
                                type="text"
                                required
                                placeholder="Alex Morgan"
                                class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-950 px-3.5 py-2.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20"
                            />
                        </div>
                        <div class="space-y-1.5">
                            <label for="c-email" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Email Address</label>
                            <input
                                id="c-email"
                                v-model="email"
                                type="email"
                                required
                                placeholder="alex@example.com"
                                class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-950 px-3.5 py-2.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20"
                            />
                        </div>
                    </div>

                    <div class="space-y-1.5">
                        <label for="c-subject" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Topic</label>
                        <select
                            id="c-subject"
                            v-model="subject"
                            class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-950 px-3.5 py-2.5 text-sm focus:border-brand-500 focus:outline-none"
                        >
                            <option>Calculator Suggestion</option>
                            <option>Report a Formula or Rate Update</option>
                            <option>Advertising / Partnership Inquiry</option>
                            <option>General Feedback</option>
                        </select>
                    </div>

                    <div class="space-y-1.5">
                        <label for="c-message" class="block text-sm font-medium text-slate-700 dark:text-slate-300">Message</label>
                        <textarea
                            id="c-message"
                            v-model="message"
                            rows="5"
                            required
                            placeholder="Tell us how we can help…"
                            class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-950 px-3.5 py-2.5 text-sm focus:border-brand-500 focus:outline-none focus:ring-2 focus:ring-brand-500/20"
                        />
                    </div>

                    <button
                        type="submit"
                        :disabled="sending"
                        class="inline-flex w-full sm:w-auto items-center justify-center gap-2 rounded-xl bg-brand-600 px-6 py-2.5 text-sm font-semibold text-white shadow-xs transition hover:bg-brand-700 disabled:opacity-60 disabled:cursor-not-allowed cursor-pointer"
                    >
                        <MessageSquare class="h-4 w-4" />
                        <span>{{ sending ? 'Sending…' : 'Send Message' }}</span>
                    </button>
                </form>
            </div>

            <div class="flex items-center gap-3 rounded-2xl border border-slate-200 dark:border-slate-800 bg-slate-50 dark:bg-slate-900/50 p-5 text-sm text-slate-600 dark:text-slate-300">
                <Mail class="h-5 w-5 text-brand-600 dark:text-brand-400 shrink-0" />
                <span>Direct editorial &amp; advertising inquiries: <a href="mailto:contact@smartcalctech.com" class="font-semibold text-brand-600 dark:text-brand-400 hover:underline">contact@smartcalctech.com</a></span>
            </div>
        </div>
    </AppLayout>
</template>
