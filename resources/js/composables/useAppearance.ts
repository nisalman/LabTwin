import { ref } from 'vue';

export type Appearance = 'light' | 'dark' | 'system';

const darkScreen = window.matchMedia('(prefers-color-scheme: dark)');
const cookie = document.cookie.match(/(?:^|; )appearance=(light|dark)/)?.[1] as Appearance | undefined;
const appearance = ref<Appearance>(cookie ?? 'system');

function apply() {
    const dark = appearance.value === 'dark' || (appearance.value === 'system' && darkScreen.matches);
    document.documentElement.classList.toggle('dark', dark);
}

/** Follow the operating system while "system" is selected. */
export function followSystemAppearance() {
    darkScreen.addEventListener('change', apply);
}

export function useAppearance() {
    function setAppearance(value: Appearance) {
        appearance.value = value;
        // A cookie, so that the server renders the right theme from the start.
        document.cookie = `appearance=${value};path=/;max-age=${60 * 60 * 24 * 365};samesite=lax`;
        apply();
    }

    return { appearance, setAppearance };
}
