<script setup>

import BarnetCarousel from "../Component/Common/Section/BarnetCarousel.vue";
import {useWidgetVisibility} from "../Composables/useWidgetVisibility.js";

const props = defineProps({
  items: Object,
  fieldValue: Object
})

const {visible} = useWidgetVisibility(props.fieldValue?.visibility);
</script>

<template>
  <div v-if="visible" :class="['space-y-4 text-white',fieldValue.class,'my-12']">
    <div>
      <h2 class="text-barnet-sub-title font-300">Featured Concepts</h2>
    </div>
    <div class="relative  h-96">
      <div class="absolute w-full top-12 border h-72 border-white/50"></div>
     <div class="p-2">
       <BarnetCarousel
           auto-slide
           :slides-per-view="3"
           :slides="items"
           :description="false"
           :auto-slide-interval="5000"
       />
     </div>
    </div>
  </div>
</template>

<style scoped>

</style>
