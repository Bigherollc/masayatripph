<script setup>

import BarnetCarousel from "../Component/Common/Section/BarnetCarousel.vue";
import {useWidgetVisibility} from "../Composables/useWidgetVisibility.js";

const props = defineProps({
    items: Object,
    fieldValue: Object
})

const { visible } = useWidgetVisibility(props.fieldValue?.visibility);
</script>

<template>
    <div v-if="visible" :class="[fieldValue.class,'my-12']">
       <div class="border h-96 border-white/50 block">
           <div class="relative  ">
               <div class="flex justify-center p-4 text-white">
                  <div class="text-center">
                      <h2 class="text-barnet-sub-title font-300">{{ fieldValue.title }}</h2>
                      <div class="text-barnet-description max-w-xl" v-html="fieldValue.text"></div>
                  </div>
               </div>
              <div class="absolute px-2">
                  <BarnetCarousel
                      auto-slide
                      :slides-per-view="4"
                      :slides="items"
                      :description="false"
                      :auto-slide-interval="5000"
                  />
              </div>
           </div>
       </div>
    </div>
</template>

<style scoped>

</style>
