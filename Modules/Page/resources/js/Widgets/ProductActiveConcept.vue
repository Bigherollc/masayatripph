<script setup>
import BarnetCarousel from "../Component/Common/Section/BarnetCarousel.vue";
import {useWidgetVisibility} from "../Composables/useWidgetVisibility.js";
defineProps({
    fieldValue: Object
})
const { visible } = useWidgetVisibility(props.fieldValue?.visibility);
</script>

<template>
   <div v-if="visible" :class="[fieldValue.class]">
       Active Concept
   </div>
</template>

<style scoped>

</style>
