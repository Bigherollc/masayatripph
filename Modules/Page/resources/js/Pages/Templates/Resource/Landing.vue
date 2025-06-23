<script setup>
import IndexPageLayout from "../../../Layouts/IndexPageLayout.vue";
import BarnetCarousel from "../../../Component/Common/Section/BarnetCarousel.vue";
import VideoGrid from "./Partials/VideoGrid.vue";
import BarnetButton from "../../../Component/Common/Form/BarnetButton.vue";
import {computed} from "vue";
import {Head, usePage} from "@inertiajs/vue3";
import BarnetList from "../../../Component/Common/BarnetList.vue";
import Widget from "../../../Component/Common/Widget/Widget.vue";

const page = computed(() => usePage().props.page)

const pageHeader = {
  title: "Resources",
  description: "Barnet is always creating videos, presentations and lorem ipsum dolor sit ahment."
}
const accordionItems = [
  {
    label: 'System Type', items: [
      {label: 'Emulsifiers (8)', value: ''},
      {label: 'Solubilizers (12)', value: ''},
      {label: 'Dispersers (12)', value: ''},
      {label: 'Delivery & Deposition Vehicles (12)', value: ''},
      {label: 'Emulsifiers (8)', value: ''},
      {label: 'Solubilizers (12)', value: ''},
      {label: 'Dispersers (12)', value: ''},
      {label: 'Delivery & Deposition Vehicles (12)', value: ''},
    ]
  },
  {
    label: 'Architecture', items: [
      {label: 'Creams (4)', value: ''},
      {label: 'Solubilizers (12)', value: ''},
      {label: 'Dispersers (12)', value: ''},
      {label: 'Delivery & Deposition Vehicles (12)', value: ''},
      {label: 'Emulsifiers (8)', value: ''},
      {label: 'Solubilizers (12)', value: ''},
      {label: 'Dispersers (12)', value: ''},
      {label: 'Delivery & Deposition Vehicles (12)', value: ''},
      {label: 'Emulsifiers (8)', value: ''},
      {label: 'Solubilizers (12)', value: ''},
      {label: 'Dispersers (12)', value: ''},
      {label: 'Delivery & Deposition Vehicles (12)', value: ''},
    ]
  },
  {
    label: 'Free-of Claims', items: [
      {label: 'Creams (4)', value: ''},
      {label: 'Solubilizers (12)', value: ''},
      {label: 'Dispersers (12)', value: ''},
      {label: 'Delivery & Deposition Vehicles (12)', value: ''},
      {label: 'Emulsifiers (8)', value: ''},
      {label: 'Solubilizers (12)', value: ''},
      {label: 'Dispersers (12)', value: ''},
      {label: 'Delivery & Deposition Vehicles (12)', value: ''},
      {label: 'Emulsifiers (8)', value: ''},
      {label: 'Solubilizers (12)', value: ''},
      {label: 'Dispersers (12)', value: ''},
      {label: 'Delivery & Deposition Vehicles (12)', value: ''},
    ]
  }
]
const slides = [
  {
    image: '/assets/Images/video_thumbnail.png',
    content: ` <div class="h-full w-full flex flex-col justify-between p-12">
            <div>
                <h1 class="text-barnet-sub-title">Cleansing Oil Essence</h1>
                <p class="text-barnet-description max-w-[25rem]">Lorem ipsum dolor sit amet, consectetur adipiscing
                    elit, sed do eiusmod tempor incididunt ut labore et dolore.</p>
            </div>
            <div>
                <BarnetButton  class="font-300">
                    Learn More
                </BarnetButton>
            </div>
        </div>`
  },
  {
    title: 'Around the Clock Aging (Epigenetics) ',
    description: 'Brighten, blur and highlight for glowing youthful skin.',
    image: '/assets/Images/video_thumbnail.png'
  },
  {
    title: 'Around the Clock Aging (Epigenetics) ',
    description: 'Brighten, blur and highlight for glowing youthful skin.',
    image: '/assets/Images/video_thumbnail.png'
  },
  {
    title: 'Around the Clock Aging (Epigenetics) ',
    description: 'Brighten, blur and highlight for glowing youthful skin.',
    image: '/assets/Images/video_thumbnail.png'
  },
];
const pageStyle = computed(()=>{
  if(page.value?.bg_image_url){
    return {
      backgroundImage: `url(${page.value.bg_image_url})`,
      backgroundRepeat: 'no-repeat',
      backgroundSize: 'cover'
    };
  }
  return page.value?.bg_color
})

</script>

<template>
  <Head title="Resources"/>
  <IndexPageLayout
      :page-header="pageHeader"
      :accordion-items="accordionItems"
      :content-style="pageStyle"
  >
    <template v-if="page?.body">
      <div class="space-y-4" v-html="page.body"></div>
    </template>
    <template v-else>
      <Widget v-if="page?.widgets?.length" :widgets="page.widgets">

      </Widget>
    </template>

  </IndexPageLayout>
</template>

<style scoped>

</style>
