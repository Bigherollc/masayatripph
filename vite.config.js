import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { resolve } from 'path';
import { viteStaticCopy } from 'vite-plugin-static-copy';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/js/app.js',
                'resources/sass/app.scss',
                'resources/css/app.css'
            ],
            refresh: true,
        }),
        viteStaticCopy({
            targets: [
              {
                src: 'node_modules/@fortawesome/fontawesome-free/webfonts/*',
                dest: 'webfonts',
              },
              {
                src: 'node_modules/bootstrap-icons/font/fonts/*',
                dest: 'webfonts',
              }
            ],
        }),
    ],
    css: {
        postcss: './postcss.config.js',
    },
    build: {
        rollupOptions: {
            output: {
                sourcemap: true,
            },
        },
    }
});
