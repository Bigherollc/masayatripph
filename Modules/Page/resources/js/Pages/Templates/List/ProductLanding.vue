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
const type = computed(() => usePage().props.type)


const defaultPageHeader = {
  title: "Actives",
  description: "A collection of globally sourced, unique, well-tested specialty bioactive ingredients for the cosmetics and personal care industries featuring a variety of technologies and modes of action."
}
const pageHeader = computed(() => {
  if (page.value.title) {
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
  description: item.post_excerpt_full ?? item.product_description_logged,
  product_area: item.product_area,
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
  router.get('/' + page.value.slug, query.value, {
    preserveState: true,
    preserveScroll: true
  })
}, 500)
const pageStyle = computed(() => {
  if (page.value?.bg_image_url) {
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

    <div v-if="!request?.filter?.length" class="flex justify-between items-center text-white mb-4">
      <h2 class="text-barnet-sub-title font-300">Featured {{ type }}</h2>
    </div>
    <div class="p-6 bg-white shadow-lg font-300  text-barnet-description">
      <section class="space-y-2 ">
        <div class="px-6 pt-4">
          <BarnetList :slug="page.slug" :items="filteredProduct"/>
        </div>
      </section>
    </div>
    <div v-if="products && products.length > 10" class="mt-16 text-center">
      <BarnetButton @click="showAll = !showAll" class="font-300">
        {{ showAll ? 'See Less' : 'See More' }}
      </BarnetButton>
    </div>

  </ContentPageLayout>
</template>

<style scoped>

</style>
