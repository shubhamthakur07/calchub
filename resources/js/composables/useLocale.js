import { ref, computed } from 'vue';

export const CURRENCIES = {
    USD: { code: 'USD', symbol: '$', label: 'USD ($)', locale: 'en-US' },
    GBP: { code: 'GBP', symbol: '£', label: 'GBP (£)', locale: 'en-GB' },
    CAD: { code: 'CAD', symbol: 'C$', label: 'CAD (C$)', locale: 'en-CA' },
    AUD: { code: 'AUD', symbol: 'A$', label: 'AUD (A$)', locale: 'en-AU' },
    EUR: { code: 'EUR', symbol: '€', label: 'EUR (€)', locale: 'de-DE' },
    INR: { code: 'INR', symbol: '₹', label: 'INR (₹)', locale: 'en-IN' },
};

export const REGIONS = {
    US: { code: 'US', label: 'United States', short: 'US', flag: '🇺🇸', defaultCurrency: 'USD', dateFormat: 'MM/DD/YYYY', lang: 'en-US' },
    UK: { code: 'UK', label: 'United Kingdom', short: 'UK', flag: '🇬🇧', defaultCurrency: 'GBP', dateFormat: 'DD/MM/YYYY', lang: 'en-GB' },
    GLOBAL: { code: 'GLOBAL', label: 'Global', short: 'Global', flag: '🌐', defaultCurrency: 'USD', dateFormat: 'YYYY-MM-DD', lang: 'en-US' },
};

const region = ref('US');
const currency = ref('USD');
let initialized = false;

export function useLocale(initialRouteRegion = null) {
    if (!initialized && typeof window !== 'undefined') {
        try {
            const savedRegion = localStorage.getItem('smartcalctech-region') || localStorage.getItem('calchub-region');
            const savedCurrency = localStorage.getItem('smartcalctech-currency') || localStorage.getItem('calchub-currency');

            if (initialRouteRegion === 'UK') {
                region.value = 'UK';
                currency.value = savedCurrency && savedRegion === 'UK' ? savedCurrency : 'GBP';
            } else if (savedRegion && REGIONS[savedRegion]) {
                region.value = savedRegion;
                currency.value = savedCurrency && CURRENCIES[savedCurrency]
                    ? savedCurrency
                    : REGIONS[savedRegion].defaultCurrency;
            } else if (initialRouteRegion && REGIONS[initialRouteRegion]) {
                region.value = initialRouteRegion;
                currency.value = REGIONS[initialRouteRegion].defaultCurrency;
            }
        } catch {
            // Ignore storage errors
        }
        initialized = true;
    }

    const setRegion = (nextRegion, syncCurrency = true) => {
        if (!REGIONS[nextRegion]) return;
        region.value = nextRegion;
        if (syncCurrency) {
            currency.value = REGIONS[nextRegion].defaultCurrency;
        }
        if (typeof window !== 'undefined') {
            try {
                localStorage.setItem('smartcalctech-region', region.value);
                localStorage.setItem('smartcalctech-currency', currency.value);
                document.documentElement.lang = REGIONS[nextRegion].lang;
            } catch {
                // ignore
            }
        }
    };

    const setCurrency = (nextCurrency) => {
        if (!CURRENCIES[nextCurrency]) return;
        currency.value = nextCurrency;
        if (typeof window !== 'undefined') {
            try {
                localStorage.setItem('smartcalctech-currency', nextCurrency);
            } catch {
                // ignore
            }
        }
    };

    const activeRegion = computed(() => REGIONS[region.value] || REGIONS.US);
    const activeCurrency = computed(() => CURRENCIES[currency.value] || CURRENCIES.USD);
    const isUK = computed(() => region.value === 'UK');
    const dateFormat = computed(() => activeRegion.value.dateFormat);

    const fmtCurrency = (val, decimals = 2) => {
        const num = Number.isFinite(Number(val)) ? Number(val) : 0;
        const c = activeCurrency.value;
        try {
            return new Intl.NumberFormat(c.locale, {
                style: 'currency',
                currency: c.code,
                minimumFractionDigits: decimals,
                maximumFractionDigits: decimals,
            }).format(num);
        } catch {
            return `${c.symbol}${num.toFixed(decimals)}`;
        }
    };

    const fmtCurrencyCompact = (val) => {
        const num = Number.isFinite(Number(val)) ? Number(val) : 0;
        const c = activeCurrency.value;
        const abs = Math.abs(num);
        if (abs >= 1_000_000) return `${c.symbol}${(num / 1_000_000).toFixed(2)}M`;
        if (abs >= 1_000) return `${c.symbol}${(num / 1_000).toFixed(1)}k`;
        return `${c.symbol}${num.toFixed(0)}`;
    };

    const fmtNumber = (val, decimals = 0) => {
        const num = Number.isFinite(Number(val)) ? Number(val) : 0;
        return new Intl.NumberFormat(activeCurrency.value.locale, {
            minimumFractionDigits: decimals,
            maximumFractionDigits: decimals,
        }).format(num);
    };

    const fmtDate = (dateInput) => {
        if (!dateInput) return '';
        const d = dateInput instanceof Date ? dateInput : new Date(dateInput + (String(dateInput).length === 10 ? 'T00:00:00' : ''));
        if (Number.isNaN(d.getTime())) return '';
        const dd = String(d.getDate()).padStart(2, '0');
        const mm = String(d.getMonth() + 1).padStart(2, '0');
        const yyyy = d.getFullYear();
        if (region.value === 'UK') return `${dd}/${mm}/${yyyy}`;
        if (region.value === 'GLOBAL') return `${yyyy}-${mm}-${dd}`;
        return `${mm}/${dd}/${yyyy}`;
    };

    return {
        region,
        currency,
        activeRegion,
        activeCurrency,
        isUK,
        dateFormat,
        currencies: CURRENCIES,
        regions: REGIONS,
        setRegion,
        setCurrency,
        fmtCurrency,
        fmtCurrencyCompact,
        fmtNumber,
        fmtDate,
    };
}
