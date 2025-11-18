import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/css/global.css',
                'resources/css/home.css',
                'resources/js/app.js',
                'resources/js/home.js',
                'resources/js/recipes-data.js'
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
});
