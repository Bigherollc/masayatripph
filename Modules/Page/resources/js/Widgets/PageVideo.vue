<script setup>
import VideoPlayer from "@/Components/Player/VideoPlayer.vue";
import {computed} from "vue";
import {useWidgetVisibility} from "../Composables/useWidgetVisibility.js";

const props = defineProps({
  fieldValue: Object
})

const videoOptions = computed(()=>{
  return {
    autoplay: false,
    controls: true,
    aspectRatio: '16:9',
    sources: [
      {
        src: props.fieldValue?.video_url,
        type: 'video/mp4'
      }
    ]
  }
})
const { visible } = useWidgetVisibility(props.fieldValue?.visibility);
</script>

<template>
  <div v-if="visible" :class="[fieldValue.class]">
    <template v-if="fieldValue.video_url">
      <div class="w-full aspect-video bg-primary-600 mt-8">
        <VideoPlayer class="w-full h-full" :options="videoOptions" />
      </div>
    </template>
  </div>
</template>

<style scoped>

</style>
