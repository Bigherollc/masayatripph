<script setup>
import {useWidgetVisibility} from "../Composables/useWidgetVisibility.js";

const props = defineProps({
  fieldValue: Object
})
const { visible } = useWidgetVisibility(props.fieldValue?.visibility);
</script>

<template>
<div v-if="visible" :class="['bg-barnet-accent-light p-6 shadow-xl space-y-6', fieldValue.class]">
  <div>
    <h2 class="text-barnet-sub-title font-300">{{fieldValue.title}}</h2>
  </div>
  <div class="grid grid-cols-4 gap-8">
    <div class="text-barnet-description " v-html="fieldValue.content"></div>
    <div class="space-y-2">
      <div class="flex  items-center">
        <div class="lab-training__experience-item--icon" :style="{backgroundImage : `url('/assets/shapes/bg-polygon-fill-sm.svg')`}">
          <img  src="/assets/icons/map_marker.svg" alt="">
        </div>
        <h2 class="text-barnet-title font-300">{{fieldValue.title_left}}</h2>
      </div>
      <div class="text-barnet-description" v-html="fieldValue.content_left"></div>
    </div>
    <div class="space-y-2">
      <div class="flex  items-center">
        <div class="lab-training__experience-item--icon" :style="{backgroundImage : `url('/assets/shapes/bg-polygon-fill-sm.svg')`}">
          <img  src="/assets/icons/arrow.svg" alt="">
        </div>
        <h2 class="text-barnet-title font-300">{{fieldValue.title_center}}</h2>
      </div>
      <div class="text-barnet-description" v-html="fieldValue.content_center"></div>
    </div>
    <div class="space-y-2">
      <div class="flex items-center">
        <div class="lab-training__experience-item--icon" :style="{backgroundImage : `url('/assets/shapes/bg-polygon-fill-sm.svg')`}">
          <img  src="/assets/icons/monitor.svg" alt="">
        </div>
        <h2 class="text-barnet-title font-300">{{fieldValue.title_right}}</h2>
      </div>
      <div class="text-barnet-description" v-html="fieldValue.content_right"></div>
    </div>
  </div>
</div>
</template>

<style scoped>
.lab-training__experience-item--icon {
  display: -ms-flexbox;
  display: flex;
  -ms-flex-align: center;
  align-items: center;
  -ms-flex-pack: center;
  justify-content: center;
  -ms-flex-negative: 0;
  flex-shrink: 0;
  width: 3.5rem;
  height: 3.5rem;
  margin-right: .5rem;
  background-repeat: no-repeat;
  background-position: center;
  background-size: contain;
}
.lab-training__experience-item--icon img{
  width: 30px;
  height: 30px;
  object-fit: contain;
}
</style>
