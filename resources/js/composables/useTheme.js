import { ref } from 'vue';

const isDark = ref(false);
let themeReady = false;

export function useTheme() {
    if (!themeReady && typeof window !== 'undefined') {
        isDark.value = document.documentElement.classList.contains('dark');
        themeReady = true;
    }

    const applyTheme = (dark) => {
        isDark.value = dark;
        if (typeof window !== 'undefined') {
            document.documentElement.classList.toggle('dark', dark);
            try {
                localStorage.setItem('smartcalctech-theme', dark ? 'dark' : 'light');
            } catch {
                // ignore
            }
        }
    };

    const toggleTheme = () => {
        applyTheme(!isDark.value);
    };

    return { isDark, toggleTheme, applyTheme };
}
