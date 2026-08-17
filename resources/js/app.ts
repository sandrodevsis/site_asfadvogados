import { createInertiaApp } from '@inertiajs/vue3';
import { initializeTheme } from '@/composables/useAppearance';
import AppLayout from '@/layouts/AppLayout.vue';
import AuthLayout from '@/layouts/AuthLayout.vue';
import ClientLayout from '@/layouts/ClientLayout.vue';
import PanelLayout from '@/layouts/PanelLayout.vue';
import SettingsLayout from '@/layouts/settings/Layout.vue';
import { initializeFlashToast } from '@/lib/flashToast';

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';

createInertiaApp({
    title: (title) => (title ? `${title} - ${appName}` : appName),
    layout: (name) => {
        switch (true) {
            case name === 'Welcome':
            case name === 'Artigos':
            case name === 'Manutencao':
                return null;
            case name === 'dashboard/Cliente':
            case name === 'dashboard/ClientePerfil':
                return ClientLayout;
            case name.startsWith('auth/'):
                return AuthLayout;
            case name === 'Dashboard':
            case name === 'dashboard/Equipe':
            case name === 'dashboard/Metricas':
            case name.startsWith('users/'):
            case name.startsWith('processos/'):
            case name.startsWith('conteudo/'):
            case name.startsWith('configuracoes/'):
                return PanelLayout;
            case name.startsWith('settings/'):
                return [PanelLayout, SettingsLayout];
            default:
                return AppLayout;
        }
    },
    progress: {
        color: '#4B5563',
    },
});

// This will set light / dark mode on page load...
initializeTheme();

// This will listen for flash toast data from the server...
initializeFlashToast();
