import { createInertiaApp } from '@inertiajs/react';
import { createRoot } from 'react-dom/client';

createInertiaApp({
    pages: './pages',
    title: (title) => title ? `${title} — Khadilu Phone Hub` : 'Khadilu Phone Hub',
    setup({ el, App, props }) {
        createRoot(el).render(<App {...props} />);
    },
});
