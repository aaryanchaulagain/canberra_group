import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

const siteEntries = {
    css: [
        'resources/css/app.css',
        'resources/css/main-site/style.css',
        'resources/css/canberra-account/style.css',
        'resources/css/cbr-home-loan/style.css',
        'resources/css/cbr-advisory/style.css',
        'resources/css/admin/style.css',
    ],
    js: [
        'resources/js/app.js',
        'resources/js/main-site/main.js',
        'resources/js/canberra-account/account.js',
        'resources/js/cbr-home-loan/homeloan.js',
        'resources/js/cbr-advisory/advisory.js',
        'resources/js/admin/admin.js',
    ],
};

export default defineConfig({
    plugins: [
        laravel({
            input: [...siteEntries.css, ...siteEntries.js],
            refresh: true,
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
