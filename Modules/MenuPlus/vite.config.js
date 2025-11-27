import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import path from 'path';

export default defineConfig({
    build: {
        outDir:  path.resolve(__dirname, '../../public/build-menupplus'),
        emptyOutDir: true,
        manifest: true,
    },
    plugins: [
        laravel({
            publicDirectory: path.resolve(__dirname, '../../public'),
            buildDirectory: 'build-menuplus',
            input: [
                __dirname + '/resources/assets/sass/app.scss',
                __dirname + '/resources/assets/js/app.js'
            ],
            refresh: true,
        }),
    ],
});

//export const paths = [
//    'Modules/MenuPlus/resources/assets/sass/app.scss',
//    'Modules/MenuPlus/resources/assets/js/app.js',
//];