<script setup>

import VideoPLayer from "@/Components/Player/VideoPlayer.vue";

const props = defineProps({
  related_data: Array,
})

const data = computed(() => usePage().props.data)

import BarnetLayout from "../../../Layouts/BarnetLayout.vue";
import {Head, Link, usePage} from "@inertiajs/vue3";
import BarnetList from "../../../Component/Common/BarnetList.vue";
import FormulaTable from "./Partials/FormulaTable.vue";
import {computed} from "vue";
import IndexPageLayout from "../../../Layouts/IndexPageLayout.vue";

const cardHeaderIcon = [
  {icon: '/assets/icons/icon_pdf.svg', title: 'Formula Sheet\n(PDF)'},
]


const videoOptions = computed(() => {
  return {
    autoplay: false,
    controls: true,
    aspectRatio: '16:9',
    sources: [
      {
        src: data?.value?.video_resource,
        type: 'video/mp4'
      }
    ]
  }
})

</script>

<template>
  <Head title="Formula"/>
  <BarnetLayout  >
    <div class="py-4 max-w-6xl mx-auto">
      <div class="bg-white shadow-lg">
        <div class="grid grid-cols-2 items-center bg-barnet-accent-6 text-white px-6 py-2">
          <div>
            <h1 class="text-barnet-header leading- front-300">{{ data.title }}</h1>
            <p class="text-barnet-sm text-barnet-accent-light italic">{{ data.code }}</p>
          </div>
          <div class="italic text-barnet-sm space-y-1">

          </div>
        </div>
        <div class="h-[250px]">
          <img class="h-full w-full object-cover" :src="data.header_image_url ?? '/assets/Images/sample.png'">
        </div>
        <div class="lg:flex min-h-[28rem]">
          <div class="flex-1 p-8 font-300  text-barnet-description">
            <section class="mt-6">
              <p class="italic" v-html="data.description"></p>
            </section>
          </div>
          <div class="p-4  flex-1 ">
            <div class="lg:relative">
              <div class="lg:absolute lg:-mt-[13rem] w-full lg:w-[503px] right-0">
                <div class="bg-white shadow-lg">
                  <!--                                    <div class="grid grid-cols-2 bg-barnet-accent-4 p-4 px-6 gap-y-6 text-white">-->
                  <!--                                        <div v-for="item in cardHeaderIcon" class="flex items-center gap-4">-->
                  <!--                                            <img class="object-contain w-[48px] h-[48px]" :src="item.icon"-->
                  <!--                                                 :alt="item.title">-->
                  <!--                                            <p>{{ item.title }}</p>-->
                  <!--                                        </div>-->
                  <!--                                    </div>-->
                  <div class="details p-6">
                    <div>
                      <div class="p-6 font-200 italic space-y-4">
                        <p class="text-barnet-sub-title text-white">Key Features</p>
                        <div class="grid">
                          <ul class="max-w-md space-y-1 text-barnet-description text-white  list-disc list-inside dark:text-gray-400">
                            <template v-for="item in data.key_features?.kf_info" :key="item.item">
                              <li>
                                {{ item }}
                              </li>
                            </template>
                          </ul>
                        </div>
                      </div>
                      <hr class="border border-white mx-2">
                      <div class="p-6 font-200 italic space-y-4">
                        <p class="text-barnet-sub-title text-white">How To Use</p>
                        <ul class="max-w-md space-y-1 text-barnet-description text-white  list-disc list-inside dark:text-gray-400">
                          <template v-for="item in data.how_to_use?.htu_info" :key="item.item">
                            <li>
                              {{ item }}
                            </li>
                          </template>
                        </ul>
                      </div>
                    </div>

                  </div>
                </div>
                <!--                                <div class="flex items-center pt-6  font-300 italic gap-x-4">-->
                <!--                                    <img src="/assets/icons/icon_version.svg" alt="">-->
                <!--                                    <p class="text-barnet-description text-barnet-accent-7 ">Acid Free Version Available</p>-->
                <!--                                </div>-->
              </div>
            </div>
          </div>
        </div>
        <section class="bg-barnet-accent-6 py-4 ">
          <div class="flex flex-col lg:flex-row items-center gap-4 justify-center text-white">
            <div class="flex items-center gap-4">
              <img src="/assets/icons/icon_sample.svg" class="h-[46px] w-[46px]">
              <p class="text-white italic max-w-2xl">
                Interested in this formula? Add this starting formula to your sample cart for a closer look and a touch
                & feel experience! Please visit your sample cart to submit your sample request before leaving.
              </p>
            </div>
            <button class="bg-white h-[36px] text-barnet-accent-7 font-300 px-4 rounded italic text-[12px]">
              Request Sample
            </button>
          </div>
        </section>

        <div class="mt-8">
          <div class="flex px-6 justify-between items-center">
            <h2 class="text-barnet-sub-title">Formula</h2>
          </div>
          <section class="p-6">
            <div class="overflow-x-auto">
              <FormulaTable :data="data.ingredients"/>
            </div>
            <div class="details p-6">
              <div class="text-white italic flex gap-2 items-center">
                <img src="/assets/icons/icon_version.svg" class="w-[43px] h-[43px]">
                <div>
                  <h1 class="text-barnet-title leading-5">Flexible Formula</h1>
                  <p class="text-barnet-description leading-5">An Ethoxylate-Free version is
                    available. Contact Us for alterations.</p>
                </div>
              </div>
            </div>
          </section>
        </div>
        <section class="p-6  font-200">
          <div class="bg-barnet-accent-light p-10">
            <h1 class="text-barnet-sub-title leading-5">Processing</h1>
            <div class="mt-12 space-y-3">
              <div v-for="(item, i) in data.processing_steps?.htu_info"
                   class="italic text-barnet-title flex gap-8 items-center">
                <div
                    class="h-[61px] w-[64px] flex justify-center items-center text-white italic relative">
                  <div class="h-[68px] w-[59px] hexagon-shape bg-barnet-primary absolute z-0"></div>
                  <span class="text-barnet-title z-50">{{ i + 1 }}</span>
                </div>
                <p>{{ item }}</p>
              </div>
            </div>
          </div>
        </section>

        <section class="p-6  font-200">
          <h1 class="text-barnet-sub-title leading-5">Key Ingredients</h1>

          <div class="mt-10 space-y-6">
            <div v-for="item in data.key_ingredients" class="italic text-barnet-description">
              <h3 class="text-barnet-title text-barnet-accent-10">{{ item.ki_title }}</h3>
              <p>
                {{ item.ki_description }}
              </p>
            </div>
          </div>
        </section>

        <section class="p-6  italic font-200">
          <h1 class="text-barnet-header text-barnet-accent-8">Formula Specifications</h1>
          <div class="details p-6 mt-6">
            <div class="text-white italic grid md:grid-cols-2 gap-x-2 items-center ">
              <template v-for="item in data.specifications" :key="item.s_label">
                <div class="grid grid-cols-3 gap-x-2">
                  <div class="text-right">
                    <b>{{ item.s_label }} :</b>
                  </div>
                  <div class="col-span-2">{{ item.s_specification }}</div>
                </div>
              </template>

            </div>
          </div>
          <div class="flex gap-8 mt-10">
            <div v-for="i in 3">
              <img src="/assets/images/img_2.png" class="w-[160px] h-[160px] object-contain">
            </div>
          </div>
          <div class="mt-10">
            <h1 class="text-barnet-header">See the collection:</h1>
            <div class="flex gap-8 mt-6">
              <div v-for="i in 3" class="w-[127px] h-[189px] relative">
                <img src="/assets/images/img.png" class="w-full h-full object-contain top-0 left-0  z-0">
                <div class="z-50 absolute bottom-4 text-white left-4 leading-5 tracking-tight">Get the Glow</div>
              </div>
            </div>
          </div>
        </section>

      </div>

      <div class="bg-barnet-accent-light p-10 mt-16">
        <h2 class="text-barnet-sub-title ">About the Base</h2>
        <p class="italic text-barnet-description" v-html="data.about_the_base"></p>

        <template v-if="data.video_resource">
          <div class="w-full aspect-video bg-primary-600 mt-8">
            <VideoPLayer class="w-full h-full" :options="videoOptions"/>
          </div>
          <!--                    <p class="italic text-barnet-description text-barnet-accent-4 mt-4">Formulating with {{data.title}}</p>-->
        </template>
      </div>

      <div v-if="data.related_formula && data.related_formula.length" class="mt-20">
        <div class="flex justify-between items-center mb-6">
          <h2 class="text-barnet-sub-title text-white px-6 lg:px-0">Related Formula</h2>
        </div>
        <div class="p-6 bg-white shadow-lg font-300  text-barnet-description">
          <section class="space-y-2 mt-10">
            <div class="px-6 pt-10">
              <BarnetList route-base="page.formula.show" item-key="slug" :items="data.related_formula"/>
            </div>
          </section>
        </div>
      </div>
    </div>
  </BarnetLayout>
</template>

<style scoped>
.details {
  background-image: url("/assets/images/bg_formula_detail.png");
  background-repeat: no-repeat;
  background-size: cover;
}

.hexagon-shape {
  clip-path: polygon(0% 75%, 0% 25%, 50% 0%, 100% 25%, 100% 75%, 50% 100%);
  rotate: 90deg
}
</style>
