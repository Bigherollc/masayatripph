<script setup>
import TopNav from "../Component/Global/Navigator/TopNav.vue";
import Footer from "../Component/Global/Navigator/Footer.vue";
import {useFontSettings} from "../Composables/useFontSettings.js";
import {computed, onMounted} from "vue";
import {usePage} from "@inertiajs/vue3";
import MainLayout from "./MainLayout.vue";

const fontSettings = computed(()=> usePage().props.font_settings)

const { styles: globalStyles } = useFontSettings(fontSettings);
defineProps({
    contentStyle: Object,
    fullWidth: Boolean,
    header: {
        default: true,
        type: Boolean,
    },
    footer: {
        default: true,
        type: Boolean,
    },
})
const applyStyles = (fontSettings) => {
    const bodySettings = fontSettings['body'] || {};
    const anchorSettings = fontSettings['a'] || {};
    const paragraphSettings = fontSettings['p'] || {};

    const headingStyles = {};
    for (let i = 1; i <= 6; i++) {
        const heading = `h${i}`;
        const headingSettings = fontSettings[heading] || {};

        headingStyles[`--${heading}-font-family`] = headingSettings?.typography?.value?.family || 'default-heading-font';
        headingStyles[`--${heading}-font-size`] = headingSettings?.typography?.value?.size?.size ? `${headingSettings.typography.value.size.size}${headingSettings.typography.value.size.unit}` : `${32 - (i * 2)}px`; // Decrease size progressively
        headingStyles[`--${heading}-font-weight`] = headingSettings?.typography?.value?.weight || 'bold';
        headingStyles[`--${heading}-line-height`] = headingSettings?.typography?.value?.line_height?.size ? `${headingSettings.typography.value.line_height.size}${headingSettings.typography.value.line_height.unit}` : '1.2';
        headingStyles[`--${heading}-color`] = headingSettings?.text_color?.value || '#000';
    }

    // Apply styles to the document
    document.documentElement.style.setProperty('--body-font-family', bodySettings?.typography?.value?.family || 'default-body-font');
    document.documentElement.style.setProperty('--body-font-size', bodySettings?.typography?.value?.size?.size ? `${bodySettings.typography.value.size.size}${bodySettings.typography.value.size.unit}` : '16px');
    document.documentElement.style.setProperty('--body-line-height', bodySettings?.typography?.value?.line_height?.size ? `${bodySettings.typography.value.line_height.size}${bodySettings.typography.value.line_height.unit}` : '1.5');
    document.documentElement.style.setProperty('--body-color', bodySettings?.text_color?.value || '#000');

    document.documentElement.style.setProperty('--a-font-family', anchorSettings?.typography?.value?.family || 'default-anchor-font');
    document.documentElement.style.setProperty('--a-font-size', anchorSettings?.typography?.value?.size?.size ? `${anchorSettings.typography.value.size.size}${anchorSettings.typography.value.size.unit}` : 'inherit');
    document.documentElement.style.setProperty('--a-font-weight', anchorSettings?.typography?.value?.weight || 'inherit');
    document.documentElement.style.setProperty('--a-color', anchorSettings?.text_color?.value || '#007BFF');
    document.documentElement.style.setProperty('--a-text-decoration', anchorSettings?.typography?.value?.decoration || 'underline');

    document.documentElement.style.setProperty('--p-font-family', paragraphSettings?.typography?.value?.family || 'default-paragraph-font');
    document.documentElement.style.setProperty('--p-font-size', paragraphSettings?.typography?.value?.size?.size ? `${paragraphSettings.typography.value.size.size}${paragraphSettings.typography.value.size.unit}` : 'inherit');
    document.documentElement.style.setProperty('--p-font-weight', paragraphSettings?.typography?.value?.weight || 'inherit');
    document.documentElement.style.setProperty('--p-color', paragraphSettings?.text_color?.value || '#000');

    // Apply heading styles
    Object.entries(headingStyles).forEach(([key, value]) => {
        document.documentElement.style.setProperty(key, value);
    });
};
onMounted(()=>{
   // applyStyles(fontSettings.value)
});
</script>

<template>

    <MainLayout>
        <div
            :style="[contentStyle]"
            style="background-attachment: fixed"
            class="min-h-screen  bg-gradient-to-tr    from-barnet-neutral-2 from-50% to-barnet-neutral-1 flex flex-col bg-barnet-accent-10  font-200 ">
            <TopNav v-if="header"/>
            <div class="flex-grow mt-28">
                <slot/>
            </div>
            <Footer v-if="footer"/>
        </div>
    </MainLayout>
</template>

<style>

</style>
