<script setup>

import BarnetExplore from "../Component/Common/Section/BarnetExplore.vue";
import {computed, ref} from "vue";
import {useWidgetVisibility} from "../Composables/useWidgetVisibility.js";

const props = defineProps({
  items: Object,
    fieldValue: Object
})

const exploreTypes = computed(() => {
  const size = 4;
  const array = props.items ?? [];
  const grouped = [];
  let row = [];
  let numBlur = 0;

  for (let i = 0; i < array.length; i++) {
    if (Math.floor(Math.random() * 2) && numBlur <= 2 && row.length < size) {
      row.push({blur: true});
      numBlur++;
    }
    if(row.length >= 3 && !numBlur){
      const randIndex = Math.floor(Math.random() * (size - 1)) + 1;
      row.splice(randIndex, 0, { blur: true });
      numBlur++;
    }
    if (row.length > size) {
      grouped.push(row)
      row = [];
      numBlur = 0;
    }
    if (i === array.length - 1) {
      grouped.push(row)
    }
    row.push(array[i]);

  }
  return grouped;
});
const { visible } = useWidgetVisibility(props.fieldValue?.visibility);
</script>

<template>
  <section v-if="visible" :class="[fieldValue.class]" class="mt-[8rem] mb-[5rem] space-y-6">
    <div class="pb-12">
      <h1 class="text-barnet-sub-title text-white font-200">Explore by Type</h1>
    </div>
    <div class="mx-auto max-w-5xl ">
      <BarnetExplore :items="exploreTypes"/>
    </div>
  </section>
</template>

<style scoped>

</style>
