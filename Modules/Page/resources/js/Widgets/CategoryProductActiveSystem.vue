<script setup>

import {useWidgetVisibility} from "../Composables/useWidgetVisibility.js";
import BarnetButton from "../Component/Common/Form/BarnetButton.vue";

const props = defineProps({
  fieldValue: Object
})
const {visible} = useWidgetVisibility(props.fieldValue?.visibility);
</script>

<template>
  <div v-if="visible" :class="[fieldValue.class,'bg-barnet-primary-500 shadow-lg']">
    <div class="max-w-5xl mx-auto grid grid-cols-2 text-white gap-4 header"
         :style="{backgroundImage :  `url('/assets/images/bg-hexagon.png')`}"
    >
      <div class="space-y-8 p-8">
        <div class="space-y-2">
          <h2 class="text-barnet-sub-title leading-6  font-200"> {{ fieldValue.title }}</h2>
          <p class="text-barnet-description leading-5 font-300 tracking-tight  max-w-3xl" v-html="fieldValue.text"></p>
        </div>
        <div class="text-barnet-description leading-5 !text-white/80 font-300 tracking-tight  max-w-3xl"
             v-html="fieldValue.content"></div>
        <div>
          <a :href="fieldValue.link" :target="fieldValue.new_window ? '_blank' : ''" :class="[fieldValue.link_class]">
            <BarnetButton>{{ fieldValue.link_text }}</BarnetButton>
          </a>
        </div>
      </div>
      <div class="space-y-8 p-8">
        <div class="space-y-2">
          <h2 class="text-barnet-sub-title leading-6  font-200"> {{ fieldValue.title_right }}</h2>
          <p class="text-barnet-description leading-5 font-300 tracking-tight  max-w-3xl"
             v-html="fieldValue.text_right"></p>
        </div>
        <div class="text-barnet-description leading-5 !text-white/80 font-300 tracking-tight  max-w-3xl"
             v-html="fieldValue.content_right"></div>
        <div>
          <a :href="fieldValue.link_right" :target="fieldValue.new_window_right ? '_blank' : ''" :class="[fieldValue.link_class]">
            <BarnetButton>{{ fieldValue.link_text_right }}</BarnetButton>
          </a>
        </div>
      </div>

    </div>
  </div>

</template>

<style scoped>
.header {
  align-items: center;
  background-size: cover;
  background-position: center;
}

</style>
