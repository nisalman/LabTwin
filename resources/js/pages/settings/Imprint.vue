<script setup lang="ts">
import { useForm } from '@inertiajs/vue3';
import { onBeforeUnmount, onMounted, ref } from 'vue';
import UiButton from '@/components/UiButton.vue';
import PageHeader from '@/components/PageHeader.vue';
import { imprint } from '@/routes';
import { update } from '@/routes/imprint';

const props = defineProps<{ html: string }>();
const form = useForm({ html: props.html });
const textarea = ref<HTMLTextAreaElement>();
let editor: CkEditor | undefined;

/** The editor is a prebuilt script in public/vendor, loaded on this page only. */
function loadEditor(): Promise<void> {
    if (window.ClassicEditor) return Promise.resolve();

    return new Promise((resolve, reject) => {
        const script = document.createElement('script');
        script.src = '/vendor/ckeditor5/ckeditor.js';
        script.onload = () => resolve();
        script.onerror = reject;
        document.head.append(script);
    });
}

onMounted(async () => {
    try {
        await loadEditor();
        if (!textarea.value) return;
        editor = await window.ClassicEditor!.create(textarea.value, {
            toolbar: ['undo', 'redo', '|', 'heading', '|', 'bold', 'italic', 'link', '|', 'bulletedList', 'numberedList', 'blockQuote'],
        });
        editor.model.document.on('change:data', () => (form.html = editor!.getData()));
    } catch (error) {
        console.error(error); // The plain text area still works.
    }
});

onBeforeUnmount(() => editor?.destroy());
</script>

<template>
    <PageHeader title="Imprint">
        <UiButton variant="outlined" :href="imprint.url()">View page</UiButton>
    </PageHeader>

    <section class="card">
        <form class="max-w-4xl" @submit.prevent="form.submit(update(), { preserveScroll: true })">
            <label for="imprint-html" class="sr-only">Imprint text</label>
            <div class="prose max-w-none">
                <textarea
                    id="imprint-html"
                    ref="textarea"
                    v-model="form.html"
                    rows="18"
                    class="w-full rounded-md border border-field bg-card p-4"
                />
            </div>
            <UiButton type="submit" class="mt-6" :disabled="form.processing">Save imprint</UiButton>
        </form>
    </section>
</template>
