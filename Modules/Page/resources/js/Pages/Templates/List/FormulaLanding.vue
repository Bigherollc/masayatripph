<script setup>
import {computed, ref, watch} from "vue";
import {Head, router, usePage} from "@inertiajs/vue3";
import {debounce} from "lodash";
import ContentPageLayout from "../../../Layouts/ContentPageLayout.vue";
import BarnetList from "../../../Component/Common/BarnetList.vue";
import BarnetButton from "../../../Component/Common/Form/BarnetButton.vue";


const accordionItems = computed(() => usePage().props.filter)
const announcements = computed(() => usePage().props.announcements)
const request = computed(() => usePage().props.request);
const page = computed(() => usePage().props.page)

const filter = computed(() => usePage().props.filter)


const defaultPageHeader = {
  title: "Starter Formula",
  description: "These forward-looking and lab tested formula will kickstart your product development."
}
const pageHeader = computed(() => {
  if(page.value.title){
    return {
      title: page.value.title,
      description: page.value.short_description
    }
  }
})


const formulas = computed(() => {
  return usePage()?.props?.data?.map(item => {
    return {
      title: item.title,
      description: item.description,
      slug: item.slug,
      icon_black_url: item.icon_black_url,
      icon_url: item.icon_url,
      product_area: item.product_area,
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

const query = ref({
  filter: request.value.filter ? request.value.filter : []
});

watch(query.value, () => {
  handleFilter();
})

const handleFilter = debounce(() => {
  router.get('/'+page.value.slug, query.value, {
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
  return page?.value.bg_color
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
    <div v-if="!request?.filter?.length" class="flex justify-between items-center text-white mb-4">
      <h2 class="text-barnet-sub-title">Featured Formula</h2>
    </div>
    <div class="bg-white shadow-xl p-6">
      <BarnetList :slug="page.slug" :items="filteredFormula"/>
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
