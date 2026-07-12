import './bootstrap';
import '../css/app.css';
import 'aos/dist/aos.css';

import { createRoot } from 'react-dom/client';
import { createInertiaApp } from '@inertiajs/react';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import AOS from 'aos';

const appName = import.meta.env.VITE_APP_NAME || 'INOCARE';

createInertiaApp({
    title: (title) => `${title} - ${appName}`,
    resolve: (name) => resolvePageComponent(`./Pages/${name}.jsx`, import.meta.glob('./Pages/**/*.jsx')),
    setup({ el, App, props }) {
        const root = createRoot(el);

        root.render(<App {...props} />);

        // Initialize AOS
        AOS.init({
            duration: 600,
            once: true,
            easing: 'ease-out',
        });
    },
    progress: {
        color: '#0d9488',
    },
});

// Refresh AOS on Inertia navigation
document.addEventListener('inertia:finish', () => {
    AOS.refresh();
});
