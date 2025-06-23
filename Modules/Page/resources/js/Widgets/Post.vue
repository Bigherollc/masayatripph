<script setup>
import {useWidgetVisibility} from "../Composables/useWidgetVisibility.js";

const props = defineProps({
  items: Object,
  fieldValue: Object
})

const { visible } = useWidgetVisibility(props.fieldValue?.visibility);
</script>

<template>
  <div v-if="visible" :class="[fieldValue.class]" class="bg-barnet-accent-light">
    <div class="mx-auto max-w-5xl p-6 space-y-4">
      <h2 class="text-barnet-sub-title leading-6 uppercase font-200"> {{fieldValue['title']}} </h2>
      <div class="grid sm:grid-cols-2 md:grid-cols-3 gap-6">
        <div v-for="item in items" class="space-y-2">
          <div class="aspect-video post" :style="{backgroundImage :  `url(${item.featured_image_path ?? '/assets/images/bg-hexagon.png'})`}"></div>
          <div>
            <p class="font-400 text-barnet-description">Trends</p>
            <p class="text-barnet-title line-clamp-2 font-400 text-barnet-accent-7">{{item.title}}</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped>
.post {
  align-items: center;
  background-size: cover;
  background-position: center;
}
</style>
