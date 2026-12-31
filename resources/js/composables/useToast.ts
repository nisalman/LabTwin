import { ref } from 'vue';
import type { Toast } from '@/types';

const current = ref<Toast | null>(null);
let timer: number | undefined;

/** One message at a time, as Material's snackbar asks for. */
export function useToast() {
    function dismiss() {
        window.clearTimeout(timer);
        current.value = null;
    }

    function show(toast: Toast) {
        dismiss();
        current.value = toast;
        timer = window.setTimeout(dismiss, toast.kind === 'error' ? 10_000 : 5_000);
    }

    return { current, show, dismiss };
}
