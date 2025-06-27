import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';

export default defineConfig({
    build: {
        outDir: '../../public/build-dining',
        emptyOutDir: true
    },
    plugins: [
        laravel({
            hotFile: '../../storage-setting/dining-vite.hot',
            publicDirectory: '../../public',
            buildDirectory: 'build-dining',
            input: [
                __dirname + '/resources/assets/sass/app.scss',
                __dirname + '/resources/assets/js/app.js'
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
        // host: 'masayatriph.test',
        host: 'localhost',
        hotFile: '../../storage-setting/dining-vite.hot',
        watch: {
            usePolling: true,
          }
    }
});
