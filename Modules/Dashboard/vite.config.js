import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';
import path from 'path';

export default defineConfig({
    build: {
        outDir:  path.resolve(__dirname, '../../public/build-dashboards'),
        emptyOutDir: true
    },
    plugins: [
        laravel({
            hotFile: '../../storage-setting/dashboards-vite.hot',
            publicDirectory: path.resolve(__dirname, '../../public'),
            buildDirectory: 'build-dashboards',
           input: [
                'resources/assets/sass/app.scss',
                'resources/assets/js/app.js',
            ],
            refresh: true,
        }),
        vue({
            template: {
                transformAssetUrls: {
                    base: null,
                    includeAbsolute: false,
                },
            },
        })
    ],
    resolve: {
        extensions: ['.js', '.vue', '.json'],  // This is important for automatic .vue resolution
        alias: {
            vue: 'vue/dist/vue.esm-bundler.js',
        },
    },
    server: {
        hot: true,
        host: 'masayatriph.test',
        hotFile: '../../storage-setting/dashboards-vite.hot',
        watch: {
            usePolling: true,
        }
    }
});
