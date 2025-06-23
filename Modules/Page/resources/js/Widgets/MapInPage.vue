<script setup>

import {useWidgetVisibility} from "../Composables/useWidgetVisibility.js";

const props = defineProps({
  items: Object,
  fieldValue: Object
})

const {visible} = useWidgetVisibility(props.fieldValue?.visibility);
</script>

<template>
  <div v-if="visible" :class="[fieldValue.class]">
    <div class="grid grid-cols-2">
      <div class="space-y-4 text-white p-4">
        <div>
          <h2 class="text-barnet-sub-title font-300">{{ fieldValue.title_1 }}</h2>
          <div class="text-barnet-description text-black max-w-xl" v-html="fieldValue.text_1"></div>
        </div>
        <div>
          <h2 class="text-barnet-sub-title font-300">{{ fieldValue.title_2 }}</h2>
          <div class="text-barnet-description max-w-xl text-black"  v-html="fieldValue.text_2"></div>
        </div>
      </div>
      <div class="h-[414px] w-[480px] p-4">
        <img v-if="fieldValue.image_url" :src="fieldValue.image_url" class="object-cover w-full h-full" alt="">
      </div>
    </div>
  </div>
</template>

<style scoped>

</style>
