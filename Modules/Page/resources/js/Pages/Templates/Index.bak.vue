<script setup>

import BarnetLayout from "../../Layouts/BarnetLayout.vue";
import Widget from "../../Component/Common/Widget/Widget.vue";
import {computed} from "vue";
import {usePage} from "@inertiajs/vue3";
const page = computed(() => usePage().props.page)

const pageStyle = computed(()=>{
  if(page.value.bg_image_url){
    return {
      backgroundImage: `url(${page.value.bg_image_url})`,
      backgroundRepeat: 'no-repeat',
      backgroundSize: 'cover'
    };
  }
  return page.value.bg_color
})
</script>

<template>
  <BarnetLayout :content-style="pageStyle">


    <template v-if="page?.body">
      <div class="space-y-4" v-html="page.body"></div>
    </template>
    <template v-else>
      <Widget  v-if="page?.widgets?.length" :widgets="page.widgets" ></Widget>
    </template>
    <Widget  v-if="page?.widgets?.length" :widgets="page.widgets" ></Widget>
  </BarnetLayout>
</template>

<style scoped>

</style>
