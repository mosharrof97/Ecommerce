import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/sass/app.scss',
                'resources/js/app.js',
                'resources/views/themes/default/sass/app.scss',
                'resources/views/themes/default/js/app.js',
                'resources/views/themes/default/css/animate.min.css',
                'resources/views/themes/default/css/slick.css',
                'resources/views/themes/default/css/style.css',
                'resources/views/themes/default/css/custom.css',
                'resources/views/themes/default/js/main.js',
                'resources/views/themes/default/js/slick.min.js',
            ],
            refresh: true,
        }),
    ],
});
