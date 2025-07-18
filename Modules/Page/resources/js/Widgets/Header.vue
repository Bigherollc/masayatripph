<script setup>
import {useWidgetVisibility} from "../Composables/useWidgetVisibility.js";

const props = defineProps({
  fieldValue: Object
})
const { visible } = useWidgetVisibility(props.fieldValue?.visibility);
</script>

<template>
  <div v-if="visible" :class="[fieldValue.class,'about-us__header flex items-center shadow-xl']" :style="{backgroundImage :  `url('/assets/images/bg-hexagon.png')`}">
    <div class="grid grid-cols-4 gap-8 w-full  max-w-5xl mx-auto px-4">
      <div>
       <div>
         <img src="/assets/images/logo/logo-barnet.svg" alt="">
       </div>
        <h2 class="text-barnet-sub-title">{{fieldValue.title}}</h2>
      </div>
      <div class="col-span-3" v-html="fieldValue.content"></div>
    </div>
  </div>
</template>

<style scoped>
.about-us__header {
  display: -ms-flexbox;
  display: flex;
  -ms-flex-align: center;
  align-items: center;
  background-size: cover;
  background-position: center;
  height: 250px;
  color: #fff;
}
.about-us__header img {
  width: 318px;
  height: 42px;
  object-fit: contain;
}
</style>
