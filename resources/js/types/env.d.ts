/// <reference types="vite/client" />

interface Window {
    /** Set by public/vendor/ckeditor5/ckeditor.js */
    ClassicEditor?: {
        create(element: HTMLElement, config?: object): Promise<CkEditor>;
    };
}

interface CkEditor {
    getData(): string;
    destroy(): Promise<void>;
    model: { document: { on(event: 'change:data', callback: () => void): void } };
}
