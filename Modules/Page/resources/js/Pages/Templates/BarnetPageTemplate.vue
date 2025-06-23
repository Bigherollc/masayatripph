<script setup>
import {computed, onMounted, ref} from "vue";

const props = defineProps({
    template: Object,
    fullWidth: Boolean
})

const emit = defineEmits(['update:fullWidth'])

const internalWidth = computed({
    set: (val) => {
        emit('update:fullWidth', val)
    },
    get: () => props.fullWidth
});
const pageTemplate = ref([]);

const loadComponent = async () => {
    const templatePath = props.template.path;
    const componentName = templatePath
        .replace('/Modules/Page/resources/js/Pages/Templates/List/', '')
        .replace('.vue', '')
        .trim();

    // Dynamically import the component
    try {
        const componentModule = await import(`./List/${componentName}.vue`);
        pageTemplate.value = componentModule.default;
    } catch (error) {
       // console.error(`Component ${componentName} could not be loaded`, error);
        pageTemplate.value = null;
    }

};
onMounted(async () => {
    await loadComponent();
});
</script>

<template>
    <component :full-width="internalWidth" :is="pageTemplate">
        <slot/>
    </component>

</template>

<style scoped>

</style>
