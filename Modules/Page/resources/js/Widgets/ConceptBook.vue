<script setup>
import ConceptNavigation from "../Pages/Templates/Concept/Partials/ConceptNavigation.vue";
import {useWidgetVisibility} from "../Composables/useWidgetVisibility.js";

const props = defineProps({
    items: Object,
    section: String,
    list: Array,
    fieldValue: Object
})

const { visible } = useWidgetVisibility(props.fieldValue?.visibility);
</script>

<template>
    <div v-if="visible" :class="[fieldValue?.class]" class="my-24">
        <ConceptNavigation :section="section" :list="list" :data="items"/>
    </div>
</template>

<style scoped>

</style>
