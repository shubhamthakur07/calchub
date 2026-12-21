export function safeNum(value, fallback = 0, min = null, max = null) {
    const n = typeof value === 'number' ? value : parseFloat(String(value).replace(/,/g, ''));
    if (!Number.isFinite(n)) return fallback;
    let result = n;
    if (min !== null && result < min) result = min;
    if (max !== null && result > max) result = max;
    return result;
}

export function fmtPercent(value, decimals = 2) {
    const n = Number.isFinite(Number(value)) ? Number(value) : 0;
    return `${n.toFixed(decimals)}%`;
}

export async function copyToClipboard(text) {
    try {
        if (navigator?.clipboard?.writeText) {
            await navigator.clipboard.writeText(text);
            return true;
        }
    } catch {
        // Fallback below
    }
    try {
        const el = document.createElement('textarea');
        el.value = text;
        el.style.position = 'fixed';
        el.style.opacity = '0';
        document.body.appendChild(el);
        el.select();
        document.execCommand('copy');
        document.body.removeChild(el);
        return true;
    } catch {
        return false;
    }
}

export function getCalcIcon(name) {
    return name || 'calculator';
}
