<script setup>
import BarnetButton from "../Component/Common/Form/BarnetButton.vue";
import {useWidgetVisibility} from "../Composables/useWidgetVisibility.js";

const props =  defineProps({
  fieldValue: Object
})
const { visible } = useWidgetVisibility(props.fieldValue?.visibility);
</script>

<template>
  <div v-if="visible" :class="[fieldValue.class,'relative shadow']">
    <img :src="fieldValue.image_url" class="h-[20rem]">
    <div class="absolute top-0 h-full left-0 w-full flex flex-col p-6">
      <div class="space-y-2">
        <h2 class="text-barnet-sub-title font-300">{{ fieldValue.title }}</h2>
        <div class="text-barnet-description max-w-xl" v-html="fieldValue.content"></div>
      </div>
      <div class="flex-grow"></div>
      <div>
        <a :href="fieldValue.link" target="_blank">
          <BarnetButton >{{ fieldValue.link_text }}</BarnetButton>
        </a>
      </div>
    </div>
  </div>
</template>

<style scoped>

</style>
