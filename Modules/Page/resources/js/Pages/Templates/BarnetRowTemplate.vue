<script setup>
import Widget from "../../Component/Common/Widget/Widget.vue";
import {usePage} from "@inertiajs/vue3";
import {computed} from "vue";

defineProps({
  rows: Array
})
const request = computed(() => usePage().props.request);
</script>

<template>
  <div v-for="row in rows" :class="[row.class]" :style="row?.background_color?.code">
    <div :class="['mx-auto max-w-6xl space-y-4' ]">
      <div v-if="row.title && row.title_visible">
        <h2 class="text-barnet-sub-title font-400">{{row.title}}</h2>
      </div>
      <div  :class="['grid',`grid-cols-${row.columns?.reduce((total, col) => total + (col.span > 0 ? col.span : 0), 0)}`]">
        <div  v-if="!request?.filter?.length" v-for="column in row.columns" :class="['',`col-span-${column.span}`]">
          <Widget v-if="column?.widgets?.length" :widgets="column.widgets"></Widget>
        </div>
      </div>
    </div>
  </div>
</template>

<style scoped>

</style>
