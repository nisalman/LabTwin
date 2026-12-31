import { onBeforeUnmount, onMounted } from 'vue';

const MAX_GAP_MS = 50;
const MIN_LENGTH = 4;

/**
 * Handheld scanners act as keyboards: they type the code within a few
 * milliseconds per character and press Enter. This recognises that rhythm, so
 * a label can be scanned on any page without clicking into the search first.
 */
export function useBarcodeScanner(onScan: (code: string) => void) {
    let buffer = '';
    let lastKeyAt = 0;

    function onKeydown(event: KeyboardEvent) {
        const target = event.target as HTMLElement;

        if (target.closest('input, textarea, select, [contenteditable], dialog') || event.ctrlKey || event.metaKey) {
            return;
        }

        if (event.timeStamp - lastKeyAt > MAX_GAP_MS) buffer = '';
        lastKeyAt = event.timeStamp;

        if (event.key === 'Enter' && buffer.length >= MIN_LENGTH) {
            event.preventDefault();
            onScan(buffer);
            buffer = '';
        } else if (event.key.length === 1) {
            buffer += event.key;
        }
    }

    // Capture phase: a scan must not also press the focused button.
    onMounted(() => window.addEventListener('keydown', onKeydown, true));
    onBeforeUnmount(() => window.removeEventListener('keydown', onKeydown, true));
}
