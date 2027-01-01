import '../css/app.css';

import { createInertiaApp } from '@inertiajs/vue3';
import { followSystemAppearance } from '@/composables/useAppearance';
import AppLayout from '@/layouts/AppLayout.vue';
import AuthLayout from '@/layouts/AuthLayout.vue';
import PrintLayout from '@/layouts/PrintLayout.vue';

createInertiaApp({
    pages: './pages',
    title: (title) => (title ? `${title} – LabTwin` : 'LabTwin'),
    layout: (name) => {
        if (name.startsWith('auth/')) return AuthLayout;
        if (name === 'instruments/Labels') return PrintLayout;

        return AppLayout;
    },
    progress: { color: 'var(--brand)' },
});

followSystemAppearance();
