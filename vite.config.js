import { defineConfig } from "vite"
import laravel from "laravel-vite-plugin"
import { viteStaticCopy } from "vite-plugin-static-copy"
// import react from "@vitejs/plugin-react"
import vue from "@vitejs/plugin-vue"

export default defineConfig({
   plugins: [
      laravel({
         input: [
            "resources/js/app.js",
            // "resources/js/React/**/*.jsx",
            "resources/js/Vue/**/*.vue",
            "resources/sass/app.scss",
            "resources/css/app.css",
         ],
         refresh: true,
      }),
      //   react(),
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
      rollupOptions: {
         output: {
            sourcemap: true,
         },
      },
   },
})
