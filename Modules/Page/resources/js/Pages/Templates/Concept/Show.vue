<script setup>
import BarnetLayout from "../../../Layouts/BarnetLayout.vue";
import BarnetCarousel from "../../../Component/Common/Section/BarnetCarousel.vue";
import BarnetAccordion from "../../../Component/Common/Section/BarnetAccordion.vue";
import BarnetList from "../../../Component/Common/BarnetList.vue";
import {Head, usePage} from "@inertiajs/vue3";
import ConceptCarousel from "./Partials/ConceptCarousel.vue";
import {computed} from "vue";
import IndexPageLayout from "../../../Layouts/IndexPageLayout.vue";

const data = computed(() => usePage().props.data)

const slides = [
  {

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

const concepts = [
  {
    title: 'Bois Gel',
    description: 'Bois Gel is a gellant used to formulate translucent anhydrous gels. It is easy-to-use, being a pastille and having a melting point of 60°C.'
  },
  {
    title: 'Barsolve LP-7',
    description: 'A new easy-to-use solubilizer designed to incorporate hydrophilic ingredients into lipsticks. Barsolve LP-7 was tested to prevent water evaporation at high temperatures (90°C for 60 minutes).'
  },
  {
    title: 'Barsolve LP-7',
    description: 'A new easy-to-use solubilizer designed to incorporate hydrophilic ingredients into lipsticks. Barsolve LP-7 was tested to prevent water evaporation at high temperatures (90°C for 60 minutes).'
  },
  {
    title: 'NET-APS',
    description: 'α-gel emulsifier that forms a protective crystalline gel on the skin. This unique structure is ideal for formulations in which a “shield-like” barrier is required. Emulsions featuring NET-APS can contain up to 90% water, while still maintaining the feel of a cream with a much greater oil content.'
  },
  {
    title: 'Behenyl Alcohol 65',
    description: 'Having great emolliency, Behenyl Alcohol 65 improves viscosity and stabilizes emulsions. Works great with Lecinol S-10 to create light creams.'
  },
  {
    title: 'Bois Gel',
    description: 'Bois Gel is a gellant used to formulate translucent anhydrous gels. It is easy-to-use, being a pastille and having a melting point of 60°C.'
  },

]

const related_concepts = [
  {
    title: 'Around the Clock Aging (Epigenetics) ',
    description: 'Brighten, blur and highlight for glowing youthful skin.',
    image: '/assets/Images/announcement.png'
  },
  {
    title: 'Around the Clock Aging (Epigenetics) ',
    description: 'Brighten, blur and highlight for glowing youthful skin.',
    image: '/assets/Images/announcement.png'
  },
  {
    title: 'Around the Clock Aging (Epigenetics) ',
    description: 'Brighten, blur and highlight for glowing youthful skin.',
    image: '/assets/Images/announcement.png'
  },
  {
    title: 'Around the Clock Aging (Epigenetics) ',
    description: 'Brighten, blur and highlight for glowing youthful skin.',
    image: '/assets/Images/announcement.png'
  },
  {
    title: 'Around the Clock Aging (Epigenetics) ',
    description: 'Brighten, blur and highlight for glowing youthful skin.',
    image: '/assets/Images/announcement.png'
  },
  {
    title: 'Around the Clock Aging (Epigenetics) ',
    description: 'Brighten, blur and highlight for glowing youthful skin.',
    image: '/assets/Images/announcement.png'
  },
  {
    title: 'Around the Clock Aging (Epigenetics) ',
    description: 'Brighten, blur and highlight for glowing youthful skin.',
    image: '/assets/Images/announcement.png'
  },
  {
    title: 'Around the Clock Aging (Epigenetics) ',
    description: 'Brighten, blur and highlight for glowing youthful skin.',
    image: '/assets/Images/announcement.png'
  },
  {
    title: 'Around the Clock Aging (Epigenetics) ',
    description: 'Brighten, blur and highlight for glowing youthful skin.',
    image: '/assets/Images/announcement.png'
  },
];

</script>

<template>
  <Head title="Concept"/>
  <BarnetLayout>
    <div class="max-w-6xl mx-auto py-16">
      <div class="bg-white shadow-xl">
        <div class="p-6 bg-barnet-accent-8 text-white font-200 flex justify-between items-center">
          <div class="space-y-1">
            <h2 class="text-barnet-header max-w-[18rem] leading-8 uppercase font-200"> {{ data.title }} </h2>
            <p class="text-barnet-description leading-5 text-white/80  tracking-tight uppercase font-300  max-w-3xl">
              {{ data?.type?.replace(/([a-z])([A-Z])/g, '$1 $2') }}
            </p>
          </div>
          <!--            <div class="grid grid-cols-2 items-center ">-->
          <!--                <div class="flex gap-4 items-center px-4">-->
          <!--                    <svg width="48" height="48" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">-->
          <!--                        <path fill-rule="evenodd" clip-rule="evenodd" d="M38.9781 10.6913C38.9889 9.8446 38.368 9.12252 37.5302 9.00732H11.1979C10.4737 9.11632 9.90161 9.6792 9.78013 10.4023C9.65866 11.1253 10.0153 11.8446 10.6641 12.1848V31.5134C10.6624 31.8104 10.9012 32.0528 11.1979 32.0552H23.8778V34.7714L15.1905 38.2564C15.0584 38.3086 14.9525 38.4113 14.8963 38.5418C14.84 38.6724 14.838 38.82 14.8907 38.952C14.9714 39.157 15.1678 39.293 15.3879 39.2961C15.4585 39.2956 15.5282 39.2806 15.5927 39.2521L24.4189 35.7232L33.2451 39.2521C33.3094 39.2814 33.3792 39.2964 33.4498 39.2961C33.6699 39.293 33.8664 39.157 33.9471 38.952C33.9998 38.82 33.9978 38.6724 33.9415 38.5418C33.8852 38.4113 33.7793 38.3086 33.6473 38.2564L24.9527 34.7714V32.0552H37.5302C37.6738 32.0556 37.8117 31.9986 37.9133 31.8969C38.0148 31.7952 38.0717 31.6572 38.0713 31.5134V12.1848C38.6297 11.8969 38.9799 11.3201 38.9781 10.6913V10.6913ZM11.1979 10.0909H37.5302C37.7603 10.2006 37.9037 10.4362 37.8958 10.6913C37.9051 10.929 37.7559 11.1441 37.5302 11.2184H11.1979C10.9741 11.1414 10.8261 10.928 10.8323 10.6913C10.8284 10.4373 10.9706 10.2037 11.1979 10.0909V10.0909ZM36.9964 30.9789H11.739V12.2946H36.9964V30.9789Z" fill="white"/>-->
          <!--                    </svg>-->
          <!--                    <p class="text-barnet-description leading-5  tracking-tight italic max-w-3xl">-->
          <!--                        Concept <br> Presentation-->
          <!--                    </p>-->
          <!--                </div>-->
          <!--                <div class="border-l flex gap-4 items-center px-4">-->
          <!--                    <svg width="64" height="64" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg">-->
          <!--                        <path fill-rule="evenodd" clip-rule="evenodd" d="M27.7299 23.93C26.2899 23.62 26.5399 25.45 26.5399 25.45V37.11C26.5399 37.11 26.5599 39.77 27.8099 39.24C28.8699 38.68 41.5799 32.12 41.5799 32.12C41.5799 32.12 29.1699 24.24 27.7299 23.93ZM28.1599 36.92V26.06L38.8599 32.2L28.1599 36.92ZM47.6099 22.06C47.4336 21.1144 46.7358 20.3508 45.8099 20.09C36.6028 18.7206 27.2501 18.6365 18.0199 19.84C17.1417 19.9463 16.4231 20.5891 16.2199 21.45C14.5999 28.1705 14.5999 35.1796 16.2199 41.9C16.4199 42.76 18.8999 43.56 18.0199 43.51C27.2813 43.9585 36.5613 43.8516 45.8099 43.19C46.6406 43.2438 47.3939 42.704 47.6099 41.9C49.2301 35.3859 49.2301 28.5741 47.6099 22.06V22.06ZM45.5499 41.03C36.4859 41.9664 27.3565 42.0935 18.2699 41.41C16.7298 35.0114 16.7298 28.3387 18.2699 21.94C27.3449 20.9631 36.5047 21.0873 45.5499 22.31C47.0999 28.4538 47.0999 34.8863 45.5499 41.03V41.03Z" fill="white"/>-->
          <!--                    </svg>-->
          <!--                    <p class="text-barnet-description leading-5  tracking-tight italic max-w-3xl">-->
          <!--                        Concept <br> Video Title-->
          <!--                    </p>-->
          <!--                </div>-->
          <!--            </div>-->
        </div>
        <section class="h-[250px] relative">
          <img :src="data.header_image_url ??  '/assets/images/img_7.png'" class="w-full object-cover h-full bg-barnet-accent-7">
          <div
              :class="[{'!text-white' : data.header_style === 'dark'},{'!text-black' : data.header_style === 'light'}]"
              class="text-barnet-description leading-5 font-300 text-white tracking-tight italic max-w-lg absolute top-6 left-6 "
              v-html="data.description"></div>
        </section>
        <div class="p-6 space-y-6">
          <!--            <div  class="bg-barnet-accent-light hidden lg:flex">-->
          <!--                <img src="/assets/images/img_6.png" class="w-[446px] h-[446px]">-->
          <!--                <div class="">-->
          <!--                    <ConceptCarousel auto-slide :slides-per-view="1"  :slides="slides" :auto-slide-interval="5000"/>-->
          <!--                </div>-->
          <!--            </div>-->

          <div class="pt-10">
            <div class="grid grid-cols-5 ">
              <div>
                <div class="border-b-2 pb-2 border-barnet-accent-7 mr-8 uppercase text-barnet-accent-3 italic font-200">
                  <span>Filters</span>
                </div>
                <div class="mt-10">
                  <BarnetAccordion dark :items="accordionItems"/>
                </div>
              </div>
              <div class="col-span-4">
                <div class=" grid grid-cols-4 uppercase text-barnet-accent-3 italic font-200">
                  <div class="border-b-2 pb-2 border-barnet-accent-7">
                    <span>Actives (32)</span>
                  </div>
                  <div class="border-b-2 pb-2 border-barnet-accent-7">
                    <span>Systems (40)</span>
                  </div>
                  <div class="border-b-2 pb-2 border-barnet-accent-7">
                    <span>Formula (18)</span>
                  </div>
                  <div class="border-b-2 pb-2 border-barnet-accent-7">
                    <span>Resources (3)</span>
                  </div>
                </div>
                <div v-for="i in 3" class="border-b border-primary-600">
                  <div class="py-8 mt-8">
                    <h2 class="text-barnet-sub-title leading-6  font-200"> Oxygenation </h2>
                    <p class="text-barnet-description leading-5  tracking-tight italic max-w-3xl">
                      It all starts with an idea. Concepts are collections of active ingredients, systems and inpiring
                      formula that center around a unifying idea.
                    </p>
                  </div>
                  <div class="mt-8">
                    <BarnetList :items="concepts"/>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="mt-20 mb-36">
        <div
            class="mx-auto min-w-[1140px] max-w-[1140px] border-2 border-white border-opacity-25  justify-center relative  min-h-[25rem]">
          <div class="text-center p-6">
            <h1 class="text-barnet-sub-title text-white font-200">Related Concepts</h1>
          </div>
          <div class="w-full flex justify-center absolute top-[4.5rem]">
            <BarnetCarousel auto-slide :slides="related_concepts"/>
          </div>
        </div>
      </div>
    </div>
  </BarnetLayout>
</template>

<style scoped>

</style>
