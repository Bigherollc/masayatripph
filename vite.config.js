import { defineConfig } from "vite";
import laravel from "laravel-vite-plugin";
import { viteStaticCopy } from "vite-plugin-static-copy";
import vue from '@vitejs/plugin-vue'
import path from 'path'

export default defineConfig({
    server: {
        host: '127.0.0.1',
        port: 5173,
    },
    resolve: {
        alias: {
          'vue': 'vue/dist/vue.esm-bundler.js'
        }
    },
    plugins: [
        laravel({
            input: [
                "resources/js/app.js",
                "resources/js/navigation.js",
                // 'resources/js/React/**/*.jsx',
                "resources/sass/app.scss",
                "resources/css/app.css",
                "resources/css/navigation.css",
                "Modules/Dashboard/Resources/assets/js/app.js",
                "Modules/Dashboard/Resources/assets/sass/app.scss",
            ],
            refresh: true,
            buildDirectory: "build-dashboards",
        }),
        vue(),
        viteStaticCopy({
            targets: [
                {
                    src: "node_modules/@fortawesome/fontawesome-free/webfonts/*",
                    dest: "webfonts",
                },
                {
                    src: "node_modules/bootstrap-icons/font/fonts/*",
                    dest: "webfonts",
                },
            ],
        }),
    ],
    css: {
        postcss: "./postcss.config.js",
    },
    build: {
        sourcemap: true,
    },
});
