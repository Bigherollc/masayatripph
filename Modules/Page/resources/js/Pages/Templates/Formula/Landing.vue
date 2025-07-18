<script setup>
import IndexPageLayout from "../../../Layouts/IndexPageLayout.vue";
import BarnetCarousel from "../../../Component/Common/Section/BarnetCarousel.vue";
import BarnetList from "../../../Component/Common/BarnetList.vue";
import BarnetButton from "../../../Component/Common/Form/BarnetButton.vue";
import BarnetExplore from "../../../Component/Common/Section/BarnetExplore.vue";
import {computed, ref, watch} from "vue";
import {Head, router, usePage} from "@inertiajs/vue3";
import {debounce} from "lodash";
import Widget from "../../../Component/Common/Widget/Widget.vue";


const filter = computed(() => usePage().props.filter)
const announcements = computed(() => usePage().props.announcements)
const page = computed(() => usePage().props.page)
const formula_types = computed(() => usePage().props.formula_types)


const defaultPageHeader = {
  title: "Starter Formula",
  description: "These forward-looking and lab tested formula will kickstart your product development."
}
const pageHeader = computed(() => {
  return {
    title: page.value.title,
    description: page.value.subtitle
  }
})


const formula_collection = computed(() => usePage().props.formula_collection)
const featuredFormulas = computed(() => usePage().props.data)


const request = computed(() => usePage().props.request);
const model = computed(() => usePage().props.model);
const slug = computed(() => usePage().props.slug);

const query = ref({
  filter: request.value.filter ? request.value.filter : []
});

const formulas = computed(() => {
  return usePage()?.props?.data?.map(item => {
    return {
      title: item.title,
      description: item.description,
      slug: item.slug
    }
  })
})


const showAll = ref(false);

const filteredFormula = computed(() => {
  if (!showAll.value) {
    return formulas.value.slice(0, 10);
  }

  return formulas.value
})


watch(query.value, () => {
  handleFilter();
})

const handleFilter = debounce(() => {
  router.get(slug ?? route(route().current()), query.value, {
    preserveState: true,
    preserveScroll: true
  })
}, 500)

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
  <Head title="Formula"/>
  <IndexPageLayout
      :page-header="pageHeader ?? defaultPageHeader"
      :accordion-items="filter"
      v-model="query"
      :content-style="pageStyle"
  >
    <template v-if="page?.body">
      <div class="space-y-4" v-html="page.body"></div>
    </template>
    <template v-else>
      <Widget :items="{announcements: announcements,formula_types:formula_types}" v-if="page?.widgets?.length"
              :widgets="page.widgets">
        <div class="w-full">
          <div class="flex justify-between items-center text-white mb-4">
            <h2 class="text-barnet-sub-title">Featured Formula</h2>
          </div>
          <div class="p-6 bg-white shadow-lg font-300  text-barnet-description">
            <section class="space-y-2 ">
              <div class="px-6 pt-10">
                <BarnetList route-base="show-formula" item-key="slug" :items="filteredFormula"/>
              </div>
            </section>
          </div>
          <div v-if="formulas && formulas.length > 10" class="text-center mt-12">
            <BarnetButton @click="showAll = !showAll" class="font-300">
              {{ showAll ? 'See Less' : 'See More' }}
            </BarnetButton>
          </div>
        </div>
      </Widget>

      <!--           <section class="mb-8 w-full">-->
      <!--               <div>-->
      <!--                   <BarnetCarousel auto-slide :slides-per-view="1" :slides="slides" :auto-slide-interval="5000"/>-->
      <!--               </div>-->
      <!--               <hr class="border-t border-white border-opacity-25">-->
      <!--           </section>-->
      <!--           <section class="lg:mt-[7rem] mb-[8rem] space-y-6">-->
      <!--               <div class="grid lg:grid-cols-3 lg:border border-white border-opacity-25 lg:h-[18rem] ">-->
      <!--                   <div class="p-8 space-y-6">-->
      <!--                       <h1 class="text-barnet-sub-title text-white font-200">Formula Collections</h1>-->
      <!--                       <p class="text-barnet-description font-300 leading-5 italic text-white">-->
      <!--                           These concept focused collections dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore.-->
      <!--                       </p>-->
      <!--                   </div>-->
      <!--                   <div class="col-span-2 lg:relative ">-->
      <!--                       <div class="w-full flex justify-center lg:absolute lg:-mt-[3rem]">-->
      <!--                           <BarnetCarousel auto-slide :slides-per-view-md="3" :slides-per-view-sm="2" :slides-per-view="4" :slides-rows="2"-->
      <!--                                           :slides="formula_collection"/>-->
      <!--                       </div>-->
      <!--                   </div>-->
      <!--               </div>-->
      <!--           </section>-->

      <!--           <section class="mt-[17rem] mb-[5rem] space-y-6">-->
      <!--               <div class="pb-12">-->
      <!--                   <h1 class="text-barnet-sub-title text-white font-200">Explore by Type</h1>-->
      <!--               </div>-->
      <!--               <div class="mx-auto max-w-5xl ">-->
      <!--                   <BarnetExplore :items="exploreTypes"/>-->
      <!--               </div>-->
      <!--           </section>-->


      <template v-else>
        <div class="bg-white shadow-xl p-6">
          <div class="flex justify-between items-center text-white mb-4">
            <h2 class="text-barnet-sub-title">Featured Formula</h2>
          </div>
          <div class="p-6 bg-white shadow-lg font-300  text-barnet-description">
            <section class="space-y-2">
              <div class="px-6 pt-10">
                <BarnetList route-base="show-formula" item-key="slug" :items="filteredFormula"/>
              </div>
            </section>
          </div>
        </div>
        <div v-if="formulas && formulas.length > 10" class="text-center mt-12">
          <BarnetButton @click="showAll = !showAll" class="font-300">
            {{ showAll ? 'See Less' : 'See More' }}
          </BarnetButton>
        </div>
      </template>
    </template>

  </IndexPageLayout>
</template>

<style scoped>

</style>
