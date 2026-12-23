<script setup>
import { ref, computed } from 'vue';
import CalculatorLayout from '@/Components/CalculatorLayout.vue';
import NumberInput from '@/Components/NumberInput.vue';
import CopyResetBar from '@/Components/CopyResetBar.vue';
import { useLocale } from '@/composables/useLocale';
import { safeNum } from '@/utils/formatters';

const props = defineProps({
    calculator: Object,
    related: Array,
    seo: Object,
    region: String,
});

const { activeCurrency, fmtCurrency, setCurrency } = useLocale(props.region);

const models = [
    {
        id: 'gpt-4o',
        name: 'GPT-4o',
        provider: 'OpenAI',
        inputPrice: 2.50,
        outputPrice: 10.00,
        cachedDiscount: 0.50,
        batchDiscount: 0.50,
    },
    {
        id: 'gpt-4o-mini',
        name: 'GPT-4o-mini',
        provider: 'OpenAI',
        inputPrice: 0.15,
        outputPrice: 0.60,
        cachedDiscount: 0.50,
        batchDiscount: 0.50,
    },
    {
        id: 'gpt-4-turbo',
        name: 'GPT-4 Turbo',
        provider: 'OpenAI',
        inputPrice: 10.00,
        outputPrice: 30.00,
        cachedDiscount: 0.50,
        batchDiscount: 0.50,
    },
    {
        id: 'claude-3.5-sonnet',
        name: 'Claude 3.5 Sonnet',
        provider: 'Anthropic',
        inputPrice: 3.00,
        outputPrice: 15.00,
        cachedDiscount: 0.90,
        batchDiscount: 0.50,
    },
    {
        id: 'claude-3.5-haiku',
        name: 'Claude 3.5 Haiku',
        provider: 'Anthropic',
        inputPrice: 0.25,
        outputPrice: 1.25,
        cachedDiscount: 0.90,
        batchDiscount: 0.50,
    },
    {
        id: 'claude-3-opus',
        name: 'Claude 3 Opus',
        provider: 'Anthropic',
        inputPrice: 15.00,
        outputPrice: 75.00,
        cachedDiscount: 0.90,
        batchDiscount: 0.50,
    },
    {
        id: 'gemini-1.5-pro',
        name: 'Gemini 1.5 Pro',
        provider: 'Google',
        inputPrice: 1.25,
        outputPrice: 5.00,
        cachedDiscount: 0.75,
        batchDiscount: 0,
    },
    {
        id: 'gemini-1.5-flash',
        name: 'Gemini 1.5 Flash',
        provider: 'Google',
        inputPrice: 0.075,
        outputPrice: 0.30,
        cachedDiscount: 0.75,
        batchDiscount: 0,
    },
    {
        id: 'mistral-large',
        name: 'Mistral Large 2',
        provider: 'Mistral',
        inputPrice: 2.00,
        outputPrice: 6.00,
        cachedDiscount: 0,
        batchDiscount: 0,
    },
    {
        id: 'mistral-small',
        name: 'Mistral Small',
        provider: 'Mistral',
        inputPrice: 0.20,
        outputPrice: 0.60,
        cachedDiscount: 0,
        batchDiscount: 0,
    },
];

const selectedModelId = ref('gpt-4o-mini');
const monthlyInputTokens = ref(10000000);
const monthlyOutputTokens = ref(2000000);
const cachedPromptPct = ref(50);
const batchDiscountPct = ref(0);
const usdGbpRate = ref(0.79);

const selectedModel = computed(() => models.find(m => m.id === selectedModelId.value) || models[0]);

const inputTokens = computed(() => safeNum(monthlyInputTokens.value));
const outputTokens = computed(() => safeNum(monthlyOutputTokens.value));
const cachedPct = computed(() => Math.max(0, Math.min(100, safeNum(cachedPromptPct.value))) / 100);
const batchPct = computed(() => Math.max(0, Math.min(100, safeNum(batchDiscountPct.value))) / 100);

const cachedInputTokens = computed(() => inputTokens.value * cachedPct.value);
const freshInputTokens = computed(() => inputTokens.value - cachedInputTokens.value);

const inputCost = computed(() => {
    const m = selectedModel.value;
    const freshCost = (freshInputTokens.value / 1_000_000) * m.inputPrice;
    const cachedCost = (cachedInputTokens.value / 1_000_000) * m.inputPrice * (1 - m.cachedDiscount);
    return freshCost + cachedCost;
});

const outputCost = computed(() => {
    const m = selectedModel.value;
    return (outputTokens.value / 1_000_000) * m.outputPrice * (1 - m.batchDiscount * batchPct.value);
});

const totalUsd = computed(() => inputCost.value + outputCost.value);
const totalGbp = computed(() => totalUsd.value * usdGbpRate.value);

const cachedSavings = computed(() => {
    const m = selectedModel.value;
    return (cachedInputTokens.value / 1_000_000) * m.inputPrice * m.cachedDiscount;
});

const batchSavings = computed(() => {
    const m = selectedModel.value;
    return (outputTokens.value / 1_000_000) * m.outputPrice * m.batchDiscount * batchPct.value;
});

const copyText = computed(() => [
    'AI Token API Cost Estimate',
    `Model: ${selectedModel.value.provider} ${selectedModel.value.name}`,
    `Monthly Input Tokens: ${inputTokens.value.toLocaleString()}`,
    `Monthly Output Tokens: ${outputTokens.value.toLocaleString()}`,
    `Cached Prompt %: ${(cachedPct.value * 100).toFixed(0)}%`,
    `Batch/Async Discount: ${(batchPct.value * 100).toFixed(0)}%`,
    `---`,
    `Input Cost: $${inputCost.value.toFixed(2)}`,
    `  Fresh: $${((freshInputTokens.value / 1_000_000) * selectedModel.value.inputPrice).toFixed(2)}`,
    `  Cached: $${((cachedInputTokens.value / 1_000_000) * selectedModel.value.inputPrice * (1 - selectedModel.value.cachedDiscount)).toFixed(2)}`,
    `Output Cost: $${outputCost.value.toFixed(2)}`,
    `Cached Savings: $${cachedSavings.value.toFixed(2)}`,
    `Batch Savings: $${batchSavings.value.toFixed(2)}`,
    `Total Monthly: $${totalUsd.value.toFixed(2)} (£${totalGbp.value.toFixed(2)} @ ${usdGbpRate.value})`,
    `Annual Projection: $${(totalUsd.value * 12).toFixed(2)} (£${(totalGbp.value * 12).toFixed(2)})`,
].join('\n'));

const allModelCosts = computed(() => {
    return models.map(m => {
        const freshCost = (freshInputTokens.value / 1_000_000) * m.inputPrice;
        const cachedCost = (cachedInputTokens.value / 1_000_000) * m.inputPrice * (1 - m.cachedDiscount);
        const outCost = (outputTokens.value / 1_000_000) * m.outputPrice * (1 - m.batchDiscount * batchPct.value);
        const total = freshCost + cachedCost + outCost;
        return { ...m, total, totalGbp: total * usdGbpRate.value };
    }).sort((a, b) => a.total - b.total);
});

const reset = () => {
    selectedModelId.value = 'gpt-4o-mini';
    monthlyInputTokens.value = 10000000;
    monthlyOutputTokens.value = 2000000;
    cachedPromptPct.value = 50;
    batchDiscountPct.value = 0;
    usdGbpRate.value = 0.79;
};
</script>

<template>
    <CalculatorLayout :calculator="calculator" :related="related" :seo="seo" :region="region">
        <div class="mb-6 flex flex-wrap items-center justify-between gap-3">
            <div class="inline-flex rounded-xl bg-slate-100 dark:bg-slate-800 p-1">
                <button
                    type="button"
                    @click="setCurrency('USD')"
                    :class="['rounded-lg px-3 sm:px-4 py-1.5 text-sm font-semibold transition cursor-pointer min-h-[44px]', activeCurrency.code === 'USD' ? 'bg-white dark:bg-slate-900 shadow-xs text-slate-900 dark:text-white' : 'text-slate-500']"
                >
                    USD ($)
                </button>
                <button
                    type="button"
                    @click="setCurrency('GBP')"
                    :class="['rounded-lg px-3 sm:px-4 py-1.5 text-sm font-semibold transition cursor-pointer min-h-[44px]', activeCurrency.code === 'GBP' ? 'bg-white dark:bg-slate-900 shadow-xs text-slate-900 dark:text-white' : 'text-slate-500']"
                >
                    GBP (£)
                </button>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 sm:gap-8">
            <div class="space-y-5">
                <div class="space-y-3">
                    <label class="block text-sm font-medium text-slate-700 dark:text-slate-300">Model</label>
                    <select
                        v-model="selectedModelId"
                        class="w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3.5 py-2.5 text-sm font-semibold focus:border-brand-500 focus:outline-none h-11"
                    >
                        <option v-for="m in models" :key="m.id" :value="m.id">
                            {{ m.provider }} — {{ m.name }} (${{ m.inputPrice }}/${{ m.outputPrice }} per 1M)
                        </option>
                    </select>
                </div>

                <NumberInput
                    v-model="monthlyInputTokens"
                    label="Monthly Input Tokens"
                    :hint="`~${(monthlyInputTokens / 1000000).toFixed(1)}M tokens`"
                    :min="0"
                    :max="1000000000"
                    :slider-max="50000000"
                    :step="100000"
                    show-slider
                />

                <NumberInput
                    v-model="monthlyOutputTokens"
                    label="Monthly Output Tokens"
                    :hint="`~${(monthlyOutputTokens / 1000000).toFixed(1)}M tokens`"
                    :min="0"
                    :max="1000000000"
                    :slider-max="20000000"
                    :step="50000"
                    show-slider
                />

                <div class="pt-3 border-t border-slate-200 dark:border-slate-800 space-y-4">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">Cost Optimizations</p>

                    <div class="space-y-1.5">
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300">
                            Cached Prompt Tokens %
                            <div class="flex items-center gap-2 mt-1">
                                <input
                                    type="range"
                                    v-model.number="cachedPromptPct"
                                    min="0"
                                    max="100"
                                    step="5"
                                    class="flex-1 h-2 bg-brand-200 rounded-lg appearance-none accent-brand-600"
                                />
                                <span class="w-12 text-sm font-mono text-right">{{ cachedPromptPct }}%</span>
                            </div>
                        </label>
                        <p class="text-xs text-slate-500 dark:text-slate-400">
                            {{ selectedModel.cachedDiscount > 0 ? `Saves ${(selectedModel.cachedDiscount * 100).toFixed(0)}% on cached portion` : 'Not supported by this model' }}
                        </p>
                    </div>

                    <div class="space-y-1.5">
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300">
                            Batch/Async Discount %
                            <div class="flex items-center gap-2 mt-1">
                                <input
                                    type="range"
                                    v-model.number="batchDiscountPct"
                                    min="0"
                                    max="100"
                                    step="5"
                                    class="flex-1 h-2 bg-emerald-200 rounded-lg appearance-none accent-emerald-600"
                                />
                                <span class="w-12 text-sm font-mono text-right">{{ batchDiscountPct }}%</span>
                            </div>
                        </label>
                        <p class="text-xs text-slate-500 dark:text-slate-400">
                            {{ selectedModel.batchDiscount > 0 ? `Saves ${(selectedModel.batchDiscount * 100).toFixed(0)}% on output tokens` : 'Not supported by this model' }}
                        </p>
                    </div>

                    <div class="space-y-1.5">
                        <label class="block text-sm font-medium text-slate-700 dark:text-slate-300">
                            USD → GBP Rate
                            <input
                                type="number"
                                v-model.number="usdGbpRate"
                                step="0.001"
                                min="0.5"
                                max="1.5"
                                class="mt-1 w-full rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3.5 py-2.5 text-sm font-semibold focus:border-brand-500 focus:outline-none h-11"
                            />
                        </label>
                    </div>
                </div>

                <CopyResetBar :copy-text="copyText" @reset="reset" />
            </div>

            <div class="space-y-6">
                <div class="rounded-2xl bg-slate-50 dark:bg-slate-950/60 border border-slate-200 dark:border-slate-800 p-5">
                    <div class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                        Monthly Cost ({{ activeCurrency.code }})
                    </div>
                    <div class="mt-1 text-2xl sm:text-3xl md:text-4xl font-extrabold tracking-tight text-brand-600 dark:text-brand-400 tabular-nums">
                        {{ activeCurrency.code === 'USD' ? fmtCurrency(totalUsd) : fmtCurrency(totalGbp) }}
                    </div>
                    <p class="mt-1 text-sm text-slate-600 dark:text-slate-400">
                        Annual: <strong>{{ activeCurrency.code === 'USD' ? fmtCurrency(totalUsd * 12) : fmtCurrency(totalGbp * 12) }}</strong>
                    </p>
                </div>

                <div class="rounded-2xl border border-slate-200 dark:border-slate-800 p-5 space-y-4">
                    <h3 class="font-bold text-slate-900 dark:text-white">Cost Breakdown</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 text-sm">
                        <div class="rounded-lg bg-slate-50 dark:bg-slate-800/50 p-3">
                            <div class="text-xs text-slate-500 dark:text-slate-400">Input Tokens</div>
                            <div class="font-bold text-slate-900 dark:text-white tabular-nums">{{ (inputTokens / 1_000_000).toFixed(2) }}M</div>
                        </div>
                        <div class="rounded-lg bg-slate-50 dark:bg-slate-800/50 p-3">
                            <div class="text-xs text-slate-500 dark:text-slate-400">Output Tokens</div>
                            <div class="font-bold text-slate-900 dark:text-white tabular-nums">{{ (outputTokens / 1_000_000).toFixed(2) }}M</div>
                        </div>
                        <div class="rounded-lg bg-blue-50 dark:bg-blue-900/30 p-3">
                            <div class="text-xs text-slate-500 dark:text-slate-400">Input Cost</div>
                            <div class="font-bold text-blue-600 dark:text-blue-400 tabular-nums">{{ activeCurrency.code === 'USD' ? fmtCurrency(inputCost) : fmtCurrency(inputCost * usdGbpRate) }}</div>
                        </div>
                        <div class="rounded-lg bg-emerald-50 dark:bg-emerald-900/30 p-3">
                            <div class="text-xs text-slate-500 dark:text-slate-400">Output Cost</div>
                            <div class="font-bold text-emerald-600 dark:text-emerald-400 tabular-nums">{{ activeCurrency.code === 'USD' ? fmtCurrency(outputCost) : fmtCurrency(outputCost * usdGbpRate) }}</div>
                        </div>
                        <div class="rounded-lg bg-amber-50 dark:bg-amber-900/30 p-3">
                            <div class="text-xs text-slate-500 dark:text-slate-400">Cached Savings</div>
                            <div class="font-bold text-amber-600 dark:text-amber-400 tabular-nums">{{ activeCurrency.code === 'USD' ? fmtCurrency(cachedSavings) : fmtCurrency(cachedSavings * usdGbpRate) }}</div>
                        </div>
                        <div class="rounded-lg bg-violet-50 dark:bg-violet-900/30 p-3">
                            <div class="text-xs text-slate-500 dark:text-slate-400">Batch Savings</div>
                            <div class="font-bold text-violet-600 dark:text-violet-400 tabular-nums">{{ activeCurrency.code === 'USD' ? fmtCurrency(batchSavings) : fmtCurrency(batchSavings * usdGbpRate) }}</div>
                        </div>
                    </div>
                </div>

                <div class="rounded-2xl border border-slate-200 dark:border-slate-800 p-5">
                    <h3 class="font-bold text-slate-900 dark:text-white mb-3">Compare All Models</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[600px] text-sm text-left tabular-nums">
                            <thead class="text-xs font-semibold uppercase tracking-wide text-slate-500 dark:text-slate-400">
                                <tr>
                                    <th class="pb-2 px-2">Model</th>
                                    <th class="pb-2 px-2 text-right">Input $/1M</th>
                                    <th class="pb-2 px-2 text-right">Output $/1M</th>
                                    <th class="pb-2 px-2 text-right">Monthly Cost</th>
                                    <th class="pb-2 px-2 text-right">Annual Cost</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-200 dark:divide-slate-800">
                                <tr
                                    v-for="m in allModelCosts"
                                    :key="m.id"
                                    :class="[
                                        'hover:bg-slate-50/70 dark:hover:bg-slate-800/40',
                                        m.id === selectedModelId ? 'bg-brand-50/50 dark:bg-brand-950/30' : '',
                                    ]"
                                >
                                    <td class="py-2 px-2 font-medium">{{ m.provider }} {{ m.name }}</td>
                                    <td class="py-2 px-2 text-right">${{ m.inputPrice.toFixed(2) }}</td>
                                    <td class="py-2 px-2 text-right">${{ m.outputPrice.toFixed(2) }}</td>
                                    <td class="py-2 px-2 text-right font-bold text-brand-600 dark:text-brand-400">
                                        ${{ m.total.toFixed(2) }} (£{{ m.totalGbp.toFixed(2) }})
                                    </td>
                                    <td class="py-2 px-2 text-right text-slate-600 dark:text-slate-400">
                                        ${{ (m.total * 12).toFixed(0) }} (£{{ (m.totalGbp * 12).toFixed(0) }})
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="rounded-xl bg-amber-50 dark:bg-amber-950/30 border border-amber-200 dark:border-amber-800/50 p-4 text-sm text-amber-800 dark:text-amber-300">
                    <p class="font-semibold">⚠️ Disclaimer: Estimates only.</p>
                    <p class="mt-1">Prices based on publicly announced 2026 rates and can change without notice. Cached prompt discounts: OpenAI 50%, Anthropic 90% (on cache write), Google 75%. Batch discounts: OpenAI 50%, Anthropic 50%. Token counts are approximate — 1 token ≈ 0.75 English words. Use provider tokenizers (e.g., tiktoken) for precise counts. Always verify on official pricing pages before budgeting.</p>
                </div>
            </div>
        </div>
    </CalculatorLayout>
</template>