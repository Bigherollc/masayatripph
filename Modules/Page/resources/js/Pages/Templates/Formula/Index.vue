<script setup>
import IndexPageLayout from "../../../Layouts/IndexPageLayout.vue";
import BarnetList from "../../../Component/Common/BarnetList.vue";
import BarnetButton from "../../../Component/Common/Form/BarnetButton.vue";
import {computed, onBeforeMount, onMounted, ref, watch} from "vue";
import {Head, router, usePage} from "@inertiajs/vue3";
import Widget from "../../../Component/Common/Widget/Widget.vue";
import {debounce} from "lodash";

const announcements = computed(() => usePage().props.announcements)
const page = computed(() => usePage().props.page)
const filter = computed(() => usePage().props.filter)

// const accordionItems = [
//   {
//     label: 'Type', items: [
//       {label: 'Emulsifiers (8)', value: ''},
//       {label: 'Solubilizers (12)', value: ''},
//       {label: 'Dispersers (12)', value: ''},
//       {label: 'Delivery & Deposition Vehicles (12)', value: ''},
//       {label: 'Emulsifiers (8)', value: ''},
//       {label: 'Solubilizers (12)', value: ''},
//       {label: 'Dispersers (12)', value: ''},
//       {label: 'Delivery & Deposition Vehicles (12)', value: ''},
//     ]
//   },
//   {
//     label: 'Free-of Claims', items: [
//       {label: 'Creams (4)', value: ''},
//       {label: 'Solubilizers (12)', value: ''},
//       {label: 'Dispersers (12)', value: ''},
//       {label: 'Delivery & Deposition Vehicles (12)', value: ''},
//       {label: 'Emulsifiers (8)', value: ''},
//       {label: 'Solubilizers (12)', value: ''},
//       {label: 'Dispersers (12)', value: ''},
//       {label: 'Delivery & Deposition Vehicles (12)', value: ''},
//       {label: 'Emulsifiers (8)', value: ''},
//       {label: 'Solubilizers (12)', value: ''},
//       {label: 'Dispersers (12)', value: ''},
//       {label: 'Delivery & Deposition Vehicles (12)', value: ''},
//     ]
//   },
//   {
//     label: 'Architecture', items: [
//       {label: 'Creams (4)', value: ''},
//       {label: 'Solubilizers (12)', value: ''},
//       {label: 'Dispersers (12)', value: ''},
//       {label: 'Delivery & Deposition Vehicles (12)', value: ''},
//       {label: 'Emulsifiers (8)', value: ''},
//       {label: 'Solubilizers (12)', value: ''},
//       {label: 'Dispersers (12)', value: ''},
//       {label: 'Delivery & Deposition Vehicles (12)', value: ''},
//       {label: 'Emulsifiers (8)', value: ''},
//       {label: 'Solubilizers (12)', value: ''},
//       {label: 'Dispersers (12)', value: ''},
//       {label: 'Delivery & Deposition Vehicles (12)', value: ''},
//     ]
//   },
//   {
//     label: 'Finish', items: [
//       {label: 'Creams (4)', value: ''},
//       {label: 'Solubilizers (12)', value: ''},
//       {label: 'Dispersers (12)', value: ''},
//       {label: 'Delivery & Deposition Vehicles (12)', value: ''},
//       {label: 'Emulsifiers (8)', value: ''},
//       {label: 'Solubilizers (12)', value: ''},
//       {label: 'Dispersers (12)', value: ''},
//       {label: 'Delivery & Deposition Vehicles (12)', value: ''},
//       {label: 'Emulsifiers (8)', value: ''},
//       {label: 'Solubilizers (12)', value: ''},
//       {label: 'Dispersers (12)', value: ''},
//       {label: 'Delivery & Deposition Vehicles (12)', value: ''},
//     ]
//   },
//   {
//     label: 'Skin Type', items: [
//       {label: 'Creams (4)', value: ''},
//       {label: 'Solubilizers (12)', value: ''},
//       {label: 'Dispersers (12)', value: ''},
//       {label: 'Delivery & Deposition Vehicles (12)', value: ''},
//       {label: 'Emulsifiers (8)', value: ''},
//       {label: 'Solubilizers (12)', value: ''},
//       {label: 'Dispersers (12)', value: ''},
//       {label: 'Delivery & Deposition Vehicles (12)', value: ''},
//       {label: 'Emulsifiers (8)', value: ''},
//       {label: 'Solubilizers (12)', value: ''},
//       {label: 'Dispersers (12)', value: ''},
//       {label: 'Delivery & Deposition Vehicles (12)', value: ''},
//     ]
//   },
//   {
//     label: 'Attributes', items: [
//       {label: 'Creams (4)', value: ''},
//       {label: 'Solubilizers (12)', value: ''},
//       {label: 'Dispersers (12)', value: ''},
//       {label: 'Delivery & Deposition Vehicles (12)', value: ''},
//       {label: 'Emulsifiers (8)', value: ''},
//       {label: 'Solubilizers (12)', value: ''},
//       {label: 'Dispersers (12)', value: ''},
//       {label: 'Delivery & Deposition Vehicles (12)', value: ''},
//       {label: 'Emulsifiers (8)', value: ''},
//       {label: 'Solubilizers (12)', value: ''},
//       {label: 'Dispersers (12)', value: ''},
//       {label: 'Delivery & Deposition Vehicles (12)', value: ''},
//     ]
//   },
//   {
//     label: 'Processing', items: [
//       {label: 'Creams (4)', value: ''},
//       {label: 'Solubilizers (12)', value: ''},
//       {label: 'Dispersers (12)', value: ''},
//       {label: 'Delivery & Deposition Vehicles (12)', value: ''},
//       {label: 'Emulsifiers (8)', value: ''},
//       {label: 'Solubilizers (12)', value: ''},
//       {label: 'Dispersers (12)', value: ''},
//       {label: 'Delivery & Deposition Vehicles (12)', value: ''},
//       {label: 'Emulsifiers (8)', value: ''},
//       {label: 'Solubilizers (12)', value: ''},
//       {label: 'Dispersers (12)', value: ''},
//       {label: 'Delivery & Deposition Vehicles (12)', value: ''},
//     ]
//   },
// ]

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
  return page?.value.bg_color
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
      <Widget :items="{announcements: announcements}" v-if="page?.widgets?.length" :widgets="page.widgets">
        <div class="bg-white shadow-xl p-6">
          <BarnetList :items="filteredFormula"/>
        </div>
        <div v-if="formulas && formulas.length > 10" class="text-center mt-24">
          <BarnetButton @click="showAll = !showAll" class="font-300">
            {{ showAll ? 'See Less' : 'See More' }}
          </BarnetButton>
        </div>
      </Widget>
      <template v-else>
        <div class="bg-white shadow-xl p-6">
          <BarnetList :items="filteredFormula"/>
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
