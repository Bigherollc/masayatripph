<script setup>
import IndexPageLayout from "../../../Layouts/IndexPageLayout.vue";
import BarnetCarousel from "../../../Component/Common/Section/BarnetCarousel.vue";
import BarnetList from "../../../Component/Common/BarnetList.vue";
import BarnetButton from "../../../Component/Common/Form/BarnetButton.vue";
import {computed, ref, watch} from "vue";
import {Head, router, usePage} from "@inertiajs/vue3";
import Widget from "../../../Component/Common/Widget/Widget.vue";
import {debounce} from "lodash";


const accordionItems = computed(() => usePage().props.filter)
const announcements = computed(() => usePage().props.announcements)
const request = computed(() => usePage().props.request);
const page = computed(() => usePage().props.page)
const slug = computed(() => usePage().props.slug);

const defaultPageHeader = {
  title: "Systems",
  description: "Innovative offering of architecture creating system formers that deliver East Asian inspired textures for unparalleled formulations."
}
const pageHeader = computed(() => {
  return {
    title: page.value.title,
    description: page.value.subtitle
  }
})


const products = computed(() => usePage().props.data.map(item => ({
  id: item.id,
  slug: item.slug,
  title: item.post_title,
  description: item.post_excerpt_full
})));

const showAll = ref(false);

const filteredProduct = computed(() => {
  if (!showAll.value) {
    return products.value.slice(0, 10);
  }

  return products.value
})

const filter = ref([])


const query = ref({
  filter: request.value.filter ? request.value.filter : []
});

watch(query.value, () => {
  handleFilter();
})

const handleFilter = debounce(() => {
  router.get(route(route().current()), query.value, {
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
  <Head title="System"/>
  <IndexPageLayout
      :page-header="pageHeader ?? defaultPageHeader"
      :accordion-items="accordionItems"
      v-model="query"
      :content-style="pageStyle"
  >

    <template v-if="page?.body">
      <div class="space-y-4" v-html="page.body"></div>
    </template>
    <template v-else>
      <Widget v-if="page?.widgets?.length" :widgets="page.widgets">
        <div class="flex justify-between items-center text-white mb-4">
          <h2 class="text-barnet-sub-title">Featured System</h2>
        </div>
        <div class="p-6 bg-white shadow-lg font-300  text-barnet-description">
          <section class="space-y-2 mt-10">
            <div class="px-6">
              <BarnetList :items="filteredProduct"/>
            </div>
          </section>
        </div>
        <div v-if="filteredProduct && filteredProduct.length > 10" class="mt-16 text-center">
          <BarnetButton @click="showAll = !showAll" class="font-300">
            {{ showAll ? 'See Less' : 'See More' }}
          </BarnetButton>
        </div>
      </Widget>
      <template v-else>
        <div class="flex justify-between items-center text-white mb-4">
          <h2 class="text-barnet-sub-title">Featured System</h2>
        </div>
        <div class="p-6 bg-white shadow-lg font-300  text-barnet-description">
          <section class="space-y-2 mt-10">
            <div class="px-6 pt-10">
              <BarnetList :items="filteredProduct"/>
            </div>
          </section>
        </div>
        <div v-if="filteredProduct && filteredProduct.length > 10" class="mt-16 text-center">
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
