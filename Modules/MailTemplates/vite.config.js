import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';
import path from 'path';

export default defineConfig({
    build: {
        outDir:  path.resolve(__dirname, '../../public/build-mailtemplates'),
        emptyOutDir: true,
        manifest: 'manifest.json'
    },
    plugins: [
        laravel({
            hotFile: '../../storage-setting/mailtemplates-vite.hot',
            publicDirectory: path.resolve(__dirname, '../../public'),
            buildDirectory: 'build-mailtemplates',
            input: [
                'Modules/MailTemplates/resources/assets/sass/app.scss',
                'Modules/MailTemplates/resources/assets/js/app.js'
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
        hotFile: '../../storage-setting/mailtemplates-vite.hot',
        watch: {
            usePolling: true,
          }
    }
});
