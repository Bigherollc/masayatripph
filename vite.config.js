import { defineConfig } from "vite";
import laravel from "laravel-vite-plugin";
import { viteStaticCopy } from "vite-plugin-static-copy";
import react from "@vitejs/plugin-react";

export default defineConfig({
    plugins: [
        laravel({
            input: [
                "resources/js/app.js",
                "resources/js/navigation.js",
                // 'resources/js/React/**/*.jsx',
                "resources/sass/app.scss",
                "resources/css/app.css",
                "resources/css/navigation.css",
            ],
            refresh: true,
        }),
        react(),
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
