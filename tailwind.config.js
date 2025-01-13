/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.css",
        "./Modules/**/*.blade.php",
        "./Modules/**/*.blade.php",
        "./Modules/**/**/*.blade.php",
        "./Modules/**/**/**/*.blade.php",
        "./Modules/**/**/**/*.blade.php",
        "./Modules/**/**/**/**/*.blade.php",
        "./Modules/**/**/**/**/**/*.blade.php",
        "./Modules/**/**/**/**/**/**/*.blade.php",
        "./Modules/**/*.js",
        "!./node_Modules",
        "./Modules/Core/Walkers/MenuWalker.php",
        "./themes/**/*.blade.php",
        "./themes/**/**/*.blade.php",
        "./themes/**/**/**/*.blade.php",
        "./resources/js/React/**/*.jsx",
    ],
    theme: {
        extend: {
            maxWidth: {
                jst: "1320px",
            },
        },
    },
    plugins: [],
    prefix: "tw-",
};
