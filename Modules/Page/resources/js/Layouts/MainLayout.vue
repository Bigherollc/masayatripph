<script setup>
import { computed, onMounted } from "vue";
import { usePage } from "@inertiajs/vue3";

// Get font settings from the page props
const fontSettings = computed(() => usePage().props.font_settings);

// Function to fetch and apply the font settings
const fetchFontSettings = async () => {
    const fontFamily = fontSettings.value?.body?.typography?.value?.family;

    if (fontFamily) {
        // Dynamically load Google Font
        const fontLink = document.createElement('link');
        fontLink.href = `https://fonts.googleapis.com/css2?family=${encodeURIComponent(fontFamily)}&display=swap`;
        fontLink.rel = 'stylesheet';
        document.head.appendChild(fontLink);

        // Apply the dynamic font to the document or main element
        document.documentElement.style.setProperty('--dynamic-font-family', `"${fontFamily}", sans-serif`);

    }else{
        document.documentElement.style.setProperty('--dynamic-font-family', `"figtree", sans-serif`);
    }
};

// Call the function when the component is mounted
onMounted(() => {
    fetchFontSettings();
});
</script>

<template>
    <main>
<!--        <pre>{{fontSettings.body}}</pre>-->
        <slot/>
    </main>
</template>

<style >
/* Apply the dynamic font using a CSS variable */
* {
    font-family: var(--dynamic-font-family, 'sans-serif') !important;
}
</style>
