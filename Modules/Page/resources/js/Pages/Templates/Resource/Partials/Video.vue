<script setup>
import {computed, onMounted, ref} from "vue";
import {Link, usePage} from '@inertiajs/vue3'

const props = defineProps({
  data: Object,
})
const page = computed(()=>usePage().props.page)
const thumbnail = ref('/img/default/video_thumbnail.png');
const duration = ref(0);

const video = ref(null);
const canvas = ref(null);

// const generateThumbnail = () => {
//   const videoElement = video.value;
//   const canvasElement = canvas.value;
//   const context = canvasElement.getContext('2d');
//
//   videoElement.crossOrigin = "anonymous"; // This might be necessary for cross-origin videos
//   videoElement.load();
//
//   videoElement.addEventListener('loadeddata', () => {
//     // Set canvas dimensions to match the video
//     canvasElement.width = videoElement.videoWidth;
//     canvasElement.height = videoElement.videoHeight;
//
//     // Get video duration
//     duration.value = videoElement.duration;
//
//     // Seek to the desired frame (for example, 1 second in)
//     videoElement.currentTime = 0;
//
//     videoElement.addEventListener('seeked', () => {
//       // Draw the frame onto the canvas
//       context.drawImage(videoElement, 0, 0, canvasElement.width, canvasElement.height);
//
//       // Convert canvas to an image URL
//       thumbnail.value = canvasElement.toDataURL('image/png');
//     }, {once: true});
//
//   }, {once: true});
// };

const formattedDuration = computed(() => {
  const minutes = Math.floor(duration.value / 60);
  const seconds = Math.floor(duration.value % 60);
  return `${minutes}:${seconds < 10 ? '0' : ''}${seconds}`;
});
onMounted(() => {
  // generateThumbnail();
});
</script>

<template>
  <div>
    <Link :href="`/${page.slug}/${data.slug}`">
      <div class="w-full group aspect-video bg-barnet-accent-2 overflow-hidden relative flex items-center justify-center cursor-pointer">
        <video ref="video" :src="data.video_url" style="display:none;"></video>
        <canvas ref="canvas" style="display:none;"></canvas>
        <img :src="thumbnail" v-if="thumbnail" alt="Video Thumbnail" class="group-hover:scale-105"/>
        <i class="absolute inset-0 flex items-center justify-center hover:scale-110">
          <svg viewBox="0 0 90 90" class="w-12 h-12 text-white">
            <path fill="#FFF" opacity="0.3"
                  d="M45 90C69.8529 90 90 69.8527 90 44.9999C90 20.1471 69.8529 0 45 0C20.1472 0 0 20.1471 0 44.9999C0 69.8527 20.1472 90 45 90Z">
            </path>
            <path fill="#00A0AE"
                  opacity="0.6"
                  d="M45 85C67.0914 85 85 67.0913 85 44.9999C85 22.9086 67.0914 5 45 5C22.9086 5 5 22.9086 5 44.9999C5 67.0913 22.9086 85 45 85Z">
            </path>
            <path
                d="M35 33.268V56.732C35 58.5212 37.0582 59.6083 38.6432 58.6344L57.8999 46.9025C59.3667 46.0192 59.3667 43.9808 57.8999 43.0749L38.6432 31.3656C37.0582 30.3917 35 31.4788 35 33.268Z"
                fill="white" opacity="0.7">
            </path>
          </svg>
        </i>
      </div>
    </Link>
    <div class="space-y-2 mt-2">
      <p class="text-barnet-description text-barnet-primary font-400 leading-5 italic">{{ data.title }}</p>
      <p class="flex items-center text-white gap-x-2">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
             class="size-4">
          <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
        </svg>
        <span class="text-barnet-primary">{{ formattedDuration }}</span>
      </p>
    </div>
  </div>
</template>

<style scoped>

</style>
