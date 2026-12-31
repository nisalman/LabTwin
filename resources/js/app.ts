import '../css/app.css';

import { createInertiaApp } from '@inertiajs/vue3';
import { followSystemAppearance } from '@/composables/useAppearance';
import AppLayout from '@/layouts/AppLayout.vue';
import AuthLayout from '@/layouts/AuthLayout.vue';
import PrintLayout from '@/layouts/PrintLayout.vue';
import SettingsLayout from '@/layouts/SettingsLayout.vue';

createInertiaApp({
    pages: './pages',
    title: (title) => (title ? `${title} – LabTwin` : 'LabTwin'),
    layout: (name) => {
        if (name.startsWith('auth/')) return AuthLayout;
        if (name === 'instruments/Labels') return PrintLayout;
        if (name.startsWith('settings/')) return [AppLayout, SettingsLayout];

        return AppLayout;
    },
    progress: { color: 'var(--md-sys-color-primary)' },
});

followSystemAppearance();
