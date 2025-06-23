<script setup>
import BarnetLayout from "../../../Layouts/BarnetLayout.vue";
import ConceptSection from "./Partials/ConceptSection.vue";
import SignInForDetails from "../../../Widgets/SignInForDetails.vue";
import ConceptNavigation from "./Partials/ConceptNavigation.vue";
import {computed} from "vue";
import {Head, usePage} from "@inertiajs/vue3";
import BarnetList from "../../../Component/Common/BarnetList.vue";
import BarnetButton from "../../../Component/Common/Form/BarnetButton.vue";
import Widget from "../../../Component/Common/Widget/Widget.vue";
import IndexPageLayout from "../../../Layouts/IndexPageLayout.vue";

const defaultPageHeader = {
  title: "Concepts",
  description: "It all starts with an idea. Concepts are collections of active ingredients, systems and inpiring formula that center around a unifying idea."
}
const pageHeader = computed(() => {
  return {
    title: page.value.title,
    description: page.value.subtitle
  }
})


const page = computed(() => usePage().props.page)

const pageStyle = computed(()=>{
  if(page?.value.bg_image_url){
    return {
      backgroundImage: `url(${page.value.bg_image_url})`,
      backgroundRepeat: 'no-repeat',
      backgroundSize: 'cover'
    };
  }
  return page?.value.bg_color
})
</script>

<template>
  <Head title="Concept"/>
  <BarnetLayout :content-style="pageStyle">
    <div>

      <header class="text-white font-100 lg:flex items-center gap-x-44  lg:p-0 p-8 space-y-4">
        <h2 class="text-barnet-header leading-6 uppercase font-200"> {{ pageHeader.title }} </h2>
        <p class="text-barnet-description leading-5  tracking-tight italic max-w-3xl">
          {{ pageHeader.description }}
        </p>
      </header>
      <template v-if="page?.body">
        <div class="space-y-4" v-html="page.body"></div>
      </template>
      <template v-else>
        <Widget v-if="page?.widgets?.length" :widgets="page.widgets"></Widget>
      </template>

    </div>

  </BarnetLayout>
</template>

<style scoped>

</style>
