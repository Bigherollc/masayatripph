/** @type {import('tailwindcss').Config} */
export default {
    content: [
        "./resources/**/*.blade.php",
        "./resources/**/*.js",
        "./resources/**/*.css",
        "./Modules/**/*.blade.php",
        "./Modules/**/*.js",
        "./themes/**/*.blade.php",
        "./resources/js/React/**/*.jsx",
        "!./node_modules",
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
