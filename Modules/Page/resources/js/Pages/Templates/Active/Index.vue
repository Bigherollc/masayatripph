<script setup>
import IndexPageLayout from "../../../Layouts/IndexPageLayout.vue";
import BarnetList from "../../../Component/Common/BarnetList.vue";
import BarnetButton from "../../../Component/Common/Form/BarnetButton.vue";
import {Head, router, usePage} from "@inertiajs/vue3";
import {computed, onMounted, ref, watch} from "vue";
import {debounce} from "lodash";
import Widget from "../../../Component/Common/Widget/Widget.vue";

const accordionItems = computed(() => usePage().props.filter)
const page = computed(() => usePage().props.page)
const announcements = computed(() => usePage().props.announcements)

const defaultPageHeader = {
  title: "Actives",
  description: "A collection of globally sourced, unique, well-tested specialty bioactive ingredients for the cosmetics and personal care industries featuring a variety of technologies and modes of action."
}
const pageHeader = computed(() => {
  return {
    title: page.value.title,
    description: page.value.subtitle
  }
})

const request = computed(() => usePage().props.request);
const model = computed(() => usePage().props.model);
const slug = computed(() => usePage().props.slug);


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
  <Head title="Actives"/>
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
        <div class="bg-white shadow-xl p-6">
          <BarnetList :items="filteredProduct"/>
        </div>
        <div v-if="products && products.length > 10" class="text-center mt-24">
          <BarnetButton @click="showAll = !showAll" class="font-300">
            {{ showAll ? 'See Less' : 'See More' }}
          </BarnetButton>
        </div>
      </Widget>

      <template v-else>
        <div class="bg-white shadow-xl p-6">
          <BarnetList :items="filteredProduct"/>
        </div>
        <div v-if="products && products.length > 10" class="text-center mt-10">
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
