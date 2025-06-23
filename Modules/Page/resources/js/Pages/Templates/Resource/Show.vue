<script setup>
import BarnetLayout from "../../../Layouts/BarnetLayout.vue";
import BarnetCarousel from "../../../Component/Common/Section/BarnetCarousel.vue";
import VideoPlayer from "@/Components/Player/VideoPlayer.vue";
import {Head, usePage} from "@inertiajs/vue3";
import {computed} from "vue";
import IndexPageLayout from "../../../Layouts/IndexPageLayout.vue";

const data = computed(()=>usePage().props.data)

const related_concepts = [
    {
        title: 'Around the Clock Aging (Epigenetics) ',
        description: 'Brighten, blur and highlight for glowing youthful skin.',
        image: '/assets/Images/announcement.png'
    },
    {
        title: 'Around the Clock Aging (Epigenetics) ',
        description: 'Brighten, blur and highlight for glowing youthful skin.',
        image: '/assets/Images/announcement.png'
    },
    {
        title: 'Around the Clock Aging (Epigenetics) ',
        description: 'Brighten, blur and highlight for glowing youthful skin.',
        image: '/assets/Images/announcement.png'
    },
    {
        title: 'Around the Clock Aging (Epigenetics) ',
        description: 'Brighten, blur and highlight for glowing youthful skin.',
        image: '/assets/Images/announcement.png'
    },
    {
        title: 'Around the Clock Aging (Epigenetics) ',
        description: 'Brighten, blur and highlight for glowing youthful skin.',
        image: '/assets/Images/announcement.png'
    },
    {
        title: 'Around the Clock Aging (Epigenetics) ',
        description: 'Brighten, blur and highlight for glowing youthful skin.',
        image: '/assets/Images/announcement.png'
    },
    {
        title: 'Around the Clock Aging (Epigenetics) ',
        description: 'Brighten, blur and highlight for glowing youthful skin.',
        image: '/assets/Images/announcement.png'
    },
    {
        title: 'Around the Clock Aging (Epigenetics) ',
        description: 'Brighten, blur and highlight for glowing youthful skin.',
        image: '/assets/Images/announcement.png'
    },
    {
        title: 'Around the Clock Aging (Epigenetics) ',
        description: 'Brighten, blur and highlight for glowing youthful skin.',
        image: '/assets/Images/announcement.png'
    },
];
const videoOptions = computed(()=>{
  return {
    autoplay: false,
    controls: true,
    aspectRatio: '16:9',
    sources: [
      {
        src: data.value?.video_url,
        type: 'video/mp4'
      }
    ]
  }
})



</script>

<template>
  <Head title="Resources"/>
    <BarnetLayout  >
        <div>
            <section>
                <h2 class="text-barnet-header text-white uppercase">{{data.title}}</h2>
                <p class="italic text-barnet-description">
                  {{data.description}}
                </p>
            </section>

            <section class="grid grid-cols-4 mt-16 ">
                <div class="aspect-video col-span-3 bg-barnet-accent-5 ">
                  <VideoPlayer class="w-full h-full" :options="videoOptions" />
                </div>
                <div class="bg-barnet-accent-2 p-6">
                    <div>
                        <h2 class="text-barnet-sub-title text-white ">Related Products</h2>
                        <p class="italic text-barnet-accent-light text-barnet-description">Barsolve NS-100</p>
                    </div>
                    <div class="mt-12">
                        <h2 class="text-barnet-sub-title text-white ">Related Formula</h2>
                        <div class="flex items-center gap-x-4 mt-4">
                            <svg width="19" height="19" viewBox="0 0 19 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M16.3272 13.728C17.5014 13.728 18.4934 13.1502 18.4934 12.3002H18.4942V2.14699C18.4942 1.29724 17.4999 0.469238 16.3249 0.469238H2.30767C1.13267 0.469238 0.232666 1.29699 0.232666 2.14699V12.3002C0.232666 13.15 1.12217 13.728 2.29717 13.728H16.3272ZM0.749916 2.44099C0.749916 1.71249 1.52467 1.03924 2.23192 1.03924V1.03799H16.4842C16.8919 1.0185 17.2889 1.17196 17.5775 1.4606C17.8661 1.74925 18.0195 2.14628 17.9999 2.55399V3.68174H0.749916V4.07674H17.9999V4.93174H0.749916V5.32674H17.9999V11.8932C17.9999 12.6217 17.3952 13.2515 16.3889 13.2515H2.72767C1.72142 13.2515 0.735666 13.0425 0.735666 12.314L0.749916 2.44099Z" fill="black"/>
                            </svg>

                            <p class="italic text-barnet-accent-light font-100 text-barnet-description">Acqua Rush Emulsion</p>
                        </div>

                        <div class="flex items-center gap-x-4 mt-4">
                            <svg width="19" height="19" viewBox="0 0 19 14" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path fill-rule="evenodd" clip-rule="evenodd" d="M16.3272 13.728C17.5014 13.728 18.4934 13.1502 18.4934 12.3002H18.4942V2.14699C18.4942 1.29724 17.4999 0.469238 16.3249 0.469238H2.30767C1.13267 0.469238 0.232666 1.29699 0.232666 2.14699V12.3002C0.232666 13.15 1.12217 13.728 2.29717 13.728H16.3272ZM0.749916 2.44099C0.749916 1.71249 1.52467 1.03924 2.23192 1.03924V1.03799H16.4842C16.8919 1.0185 17.2889 1.17196 17.5775 1.4606C17.8661 1.74925 18.0195 2.14628 17.9999 2.55399V3.68174H0.749916V4.07674H17.9999V4.93174H0.749916V5.32674H17.9999V11.8932C17.9999 12.6217 17.3952 13.2515 16.3889 13.2515H2.72767C1.72142 13.2515 0.735666 13.0425 0.735666 12.314L0.749916 2.44099Z" fill="black"/>
                            </svg>

                            <p class="italic text-barnet-accent-light font-100 text-barnet-description">Acqua Rush Emulsion</p>
                        </div>
                    </div>
                </div>
            </section>
        </div>
<!--        <div class="my-8 space-y-4">-->
<!--            <h1 class="text-barnet-sub-title text-white font-200">Related Resources</h1>-->
<!--            <div class="p-6 bg-barnet-accent-light">-->
<!--                <div class="grid grid-cols-4 gap-x-8">-->
<!--                    <template v-for="i in 4">-->
<!--                        <Video/>-->
<!--                    </template>-->
<!--                </div>-->
<!--            </div>-->
<!--        </div>-->
        <div class="mt-20 mb-36">
            <div
                class="mx-auto min-w-[1140px] max-w-[1140px] border-2 border-white border-opacity-25  justify-center relative  min-h-[25rem]">
                <div class="text-center p-6">
                    <h1 class="text-barnet-sub-title text-white font-200">Related Concepts</h1>
                </div>
                <div class="w-full flex justify-center absolute top-[4.5rem]">
                    <BarnetCarousel auto-slide :slides="related_concepts"/>
                </div>
            </div>
        </div>
    </BarnetLayout>
</template>

<style scoped>

</style>
