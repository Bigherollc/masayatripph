<script setup>
import BarnetLayout from "../../Layouts/BarnetLayout.vue";
import {computed} from "vue";
import BarnetPageTemplate from "./BarnetPageTemplate.vue";
import {Head, usePage} from "@inertiajs/vue3";
import BarnetRowTemplate from "./BarnetRowTemplate.vue";

const page = computed(()=> usePage().props.page)

const pageStyle = computed(()=>{
  if(page.value?.background?.bg_image_url){
    return {
      backgroundImage: `url(${page.value?.background?.bg_image_url})`,
      backgroundRepeat: 'no-repeat',
      backgroundSize: 'cover'
    };
  }
  return page.value?.background?.bg_color
})
</script>

<template>
    <Head :title="page?.title"/>
    <BarnetLayout
        :header="page?.template_component?.template?.options?.header"
        :footer="page?.template_component?.template?.options?.footer"
        :full-width="page?.template_component?.template?.options?.full_width"
        :content-style="pageStyle">


<!--      Has Template-->
      <template v-if="page?.template_component?.template">
        <BarnetPageTemplate  :template="page?.template_component?.template">
            <BarnetRowTemplate :rows="page?.rows"/>
        </BarnetPageTemplate>
      </template>


<!--      Default-->
      <template v-else>
        <BarnetRowTemplate :rows="page?.rows"/>
      </template>
    </BarnetLayout>
</template>

<style scoped>

</style>
