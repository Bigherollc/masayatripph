import { defineConfig } from "vite";
import laravel from "laravel-vite-plugin";
import { readdirSync, statSync } from "fs";
import { join, relative, dirname } from "path";
import { fileURLToPath } from "url";

export default defineConfig({
    build: {
        outDir: "../../public/build-general-setting",
        emptyOutDir: true,
        manifest: true,
    },
    plugins: [
        laravel({
            hotFile: '../../storage-setting/general-setting.hot',
            publicDirectory: "../../public",
            buildDirectory: "build-general-setting",
            input: [
                __dirname + "/resources/assets/sass/app.scss",
                __dirname + "/resources/assets/js/app.js",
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
        }),
    ],
    resolve: {
        extensions: [".js", ".vue", ".json"], // This is important for automatic .vue resolution
        alias: {
            vue: "vue/dist/vue.esm-bundler.js",
        },
    },
    server: {
        hot: true,
        host: 'localhost',
        hotFile: '../../storage-setting/general-setting.hot',
        watch: {
            usePolling: true,
          }
    }
});
// Scen all resources for assets file. Return array
//function getFilePaths(dir) {
//    const filePaths = [];
//
//    function walkDirectory(currentPath) {
//        const files = readdirSync(currentPath);
//        for (const file of files) {
//            const filePath = join(currentPath, file);
//            const stats = statSync(filePath);
//            if (stats.isFile() && !file.startsWith('.')) {
//                const relativePath = 'Modules/GeneralSetting/'+relative(__dirname, filePath);
//                filePaths.push(relativePath);
//            } else if (stats.isDirectory()) {
//                walkDirectory(filePath);
//            }
//        }
//    }
//
//    walkDirectory(dir);
//    return filePaths;
//}

//const __filename = fileURLToPath(import.meta.url);
//const __dirname = dirname(__filename);

//const assetsDir = join(__dirname, 'resources/assets');
//export const paths = getFilePaths(assetsDir);

//export const paths = [
//    'Modules/GeneralSetting/resources/assets/sass/app.scss',
//    'Modules/GeneralSetting/resources/assets/js/app.js',
//];
