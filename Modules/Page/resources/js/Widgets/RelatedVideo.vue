<script setup>

import VideoGrid from "../Pages/Templates/Resource/Partials/VideoGrid.vue";
import {useWidgetVisibility} from "../Composables/useWidgetVisibility.js";
import {computed} from "vue";
const props = defineProps({
    items: Object,
    section: String,
    list: Array,
    fieldValue: Object
})
const { visible } = useWidgetVisibility(props.fieldValue?.visibility);

const distinctVideos = computed(()=>{
  {
    return props.items.reduce((unique, item) => {
      if (!unique.some(obj => obj.id === item.id && obj.title === item.title)) {
        unique.push(item);
      }
      return unique;
    }, []);
  }
})
</script>

<template>

    <div v-if="visible" :class="[fieldValue.class]">
        <VideoGrid :fieldValue="fieldValue" :section="section" :list="list" :data="distinctVideos"/>
    </div>
</template>

<style scoped>

</style>
