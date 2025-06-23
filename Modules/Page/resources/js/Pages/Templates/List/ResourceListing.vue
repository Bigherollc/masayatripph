<script setup>
import {computed, ref, watch} from "vue";
import {Head, router, usePage} from "@inertiajs/vue3";
import {debounce} from "lodash";
import ContentPageLayout from "../../../Layouts/ContentPageLayout.vue";
import BarnetList from "../../../Component/Common/BarnetList.vue";
import BarnetButton from "../../../Component/Common/Form/BarnetButton.vue";
import Video from "../Resource/Partials/Video.vue";


const accordionItems = computed(() => usePage().props.filter)
const videos = computed(() => usePage().props.data)
const request = computed(() => usePage().props.request);
const page = computed(() => usePage().props.page)
const type = computed(() => usePage().props.type)


const defaultPageHeader = {
  title: "Resources",
  description: "Additional resources at your fingertips to visually explore our ingredient offerings"
}
const pageHeader = computed(() => {
  if(page.value.title){
    return {
      title: page.value.title,
      description: page.value.short_description
    }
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
    <Head :title="pageHeader.title ?? defaultPageHeader.title"/>
    <ContentPageLayout
      :page-header="pageHeader ?? defaultPageHeader"
      :accordion-items="accordionItems"
      v-model="query"
      :content-style="pageStyle"
  >
    <slot/>

    <div class="bg-white shadow-xl p-6">
     <div class="grid grid-cols-1 lg:grid-cols-3 gap-4">
       <div v-for="video in videos" class=" space-y-2 mb-4">
         <Video :data="video"/>
       </div>
     </div>
    </div>
    <div v-if="formulas && formulas.length > 10" class="text-center mt-10">
      <BarnetButton @click="showAll = !showAll" class="font-300">
        {{ showAll ? 'See Less' : 'See More' }}
      </BarnetButton>
    </div>

  </ContentPageLayout>

</template>

<style scoped>

</style>
