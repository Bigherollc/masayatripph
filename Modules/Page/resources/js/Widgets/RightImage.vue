<script setup>
import ConceptSection from "../Pages/Templates/Concept/Partials/ConceptSection.vue";
import {useWidgetVisibility} from "../Composables/useWidgetVisibility.js";

const props = defineProps({
    fieldValue: Object
})
const { visible } = useWidgetVisibility(props.fieldValue?.visibility);
</script>

<template>
    <div  v-if="visible" :class="[fieldValue.class,'my-48']" >
        <ConceptSection :data="fieldValue" :image-left="false"/>
    </div>
</template>

<style scoped>

</style>
