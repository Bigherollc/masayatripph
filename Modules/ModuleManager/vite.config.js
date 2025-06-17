import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';

export default defineConfig({
    plugins: [
        laravel({
            publicDirectory: '../../public',
            buildDirectory: 'build-modulemanager',
            input: [
                'Modules/ModuleManager/resources/assets/sass/app.scss',
                'Modules/ModuleManager/resources/assets/js/app.js',
            ],
            refresh: true,
        }),
        vue(),
    ],
});
