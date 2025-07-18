<script setup>

import BarnetCarousel from "../Component/Common/Section/BarnetCarousel.vue";
import {useWidgetVisibility} from "../Composables/useWidgetVisibility.js";

const props = defineProps({
    items: Object,
    fieldValue: {
      type: Object,
      default: {}
    }
})

const { visible } = useWidgetVisibility(props.fieldValue?.visibility);
</script>

<template>
    <div v-if="visible" :class="[fieldValue?.class]">
        <BarnetCarousel auto-slide :slides-per-view="1" :slides="items" :auto-slide-interval="5000"/>
    </div>
</template>

<style scoped>

</style>
