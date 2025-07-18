<script setup>


import {useWidgetVisibility} from "../Composables/useWidgetVisibility.js";

const props = defineProps({
  fieldValue: Object
})

const {visible} = useWidgetVisibility(props.fieldValue?.visibility);
</script>


<template>

  <div v-if="visible" :class="[fieldValue.class]">
    <div class="max-w-5xl mx-auto py-8">
      <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
        <div class="text-center space-y-2">
          <h1 class="text-6xl text-barnet-accent-light font-400">{{fieldValue.years_in_operation}}</h1>
          <p class="text-barnet-sub-title leading-6 font-300 text-black">
            Years in Operation
          </p>
        </div>
        <div class="text-center space-y-2">
          <h1 class="text-6xl text-barnet-accent-light font-400">{{fieldValue.starting_formulas}}</h1>
          <p class="text-barnet-sub-title leading-6 font-300 text-black">
            Starting Formulas
          </p>
        </div>
        <div class="text-center space-y-2">
          <h1 class="text-6xl text-barnet-accent-light font-400">{{fieldValue.years_of_experience}}</h1>
          <p class="text-barnet-sub-title leading-6 font-300 text-black">
            Years of Lab Experience
          </p>
        </div>
        <div class="text-center space-y-2">
          <h1 class="text-6xl text-barnet-accent-light font-400">{{fieldValue.countries}}</h1>
          <p class="text-barnet-sub-title leading-6 font-300 text-black">
            Countries
          </p>
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped>

</style>
