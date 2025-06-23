<script setup>

import BarnetLayout from "../../../Layouts/BarnetLayout.vue";
import {Head, Link, usePage} from "@inertiajs/vue3";
import BarnetList from "../../../Component/Common/BarnetList.vue";
import BarnetCarousel from "../../../Component/Common/Section/BarnetCarousel.vue";
import {computed} from "vue";
import VideoPLayer from "@/Components/Player/VideoPlayer.vue";
import IndexPageLayout from "../../../Layouts/IndexPageLayout.vue";



const product = computed(()=>usePage().props.data)

const videoOptions = computed(()=>{
    return {
        autoplay: false,
        controls: true,
        aspectRatio: '16:9',
        sources: [
            {
                src: product.value?.video_resource,
                type: 'video/mp4'
            }
        ]
    }
})

</script>

<template>
  <Head title="Actives"/>
    <BarnetLayout  >
        <div class="py-4 max-w-6xl mx-auto">
            <div class="bg-white shadow-lg">
                <div class="grid grid-cols-2 items-center bg-barnet-accent-6 text-white px-6 py-2">
                    <div>
                        <h1 class="text-barnet-header leading- front-300">{{product.post_title}}</h1>
                    </div>
                    <div class="italic font-300 text-barnet-sm space-y-1">
                        <p>INCI: {{product.inci_name}}</p>
                        <p>Use Level: {{product.product_usage}}</p>
                    </div>
                </div>
                <div class="h-[250px]">
                    <img class="h-full w-full object-cover" :src="product.header_image_url ?? '/assets/Images/sample.png'">
                </div>
                <div class="lg:flex min-h-[30rem]">
                    <div class="lg:flex-1 p-8 font-300  text-barnet-description">
                        <section >
                            <p class="italic" v-html="product.product_description">
                            </p>
                        </section>
                    </div>
                    <div class="p-4  lg:flex-1 ">
                        <div class="lg:relative">
                            <div class="lg:absolute lg:-mt-[13rem] w-full lg:w-[503px] right-0">
                                <div class="bg-white shadow-lg ">
                                    <div class="grid grid-cols-2 bg-barnet-accent-4 p-4 px-6 gap-y-6 text-white">
<!--                                        <div v-for="item in cardHeaderIcon" class="flex items-center gap-4">-->
<!--                                            <img class="object-contain w-[48px] h-[48px]" :src="item.icon"-->
<!--                                                 :alt="item.title">-->
<!--                                            <p>{{ item.title }}</p>-->
<!--                                        </div>-->
                                    </div>
                                    <div class="p-6 font-300 italic space-y-4">
                                        <div>
                                            <p class="text-barnet-description font-300"><span class="font-400">Usage Level: </span>{{product.product_usage}}</p>
<!--                                            <p class="text-barnet-description font-300"><span class="font-400">Conscious Beauty: </span>{{product.product_usage}}</p>-->
<!--                                            <p class="text-barnet-description font-300"><span class="font-400">Preservatives: </span>{{product.product_usage}}</p>-->
<!--                                            <p class="text-barnet-description font-300"><span class="font-400">Solubility: </span>{{product.product_usage}}</p>-->
                                            <p class="text-barnet-description font-300"><span class="font-400">ISO Natural Origin Rating: </span>{{product.product_iso}}</p>
                                        </div>

                                        <p class="text-barnet-description font-400">Key Attributes & Certifications:</p>
                                        <div class="grid grid-cols-2 gap-3">
                                            <template v-for="item in product.key_attribute" :key="item.title">
                                                <div class="flex items-center gap-3">
                                                    <img class="w-6 aspect-square" :src="item.icon ?? '/assets/Images/default.png'" :alt="item.title">
                                                    <span class="text-barnet-accent-7 italic text-barnet-description">{{
                                                            item.title
                                                        }}</span>
                                                </div>
                                            </template>
                                        </div>
                                    </div>
                                    <div class="p-6 font-300 italic space-y-4">
                                        <p class="text-barnet-description font-400">Global Compliance:</p>
                                        <div class="grid grid-cols-2 text-barnet-description">
                                            <template v-for="item in product.product_global_compliance" :key="item.label">
                                                <div class="grid grid-cols-2">
                                                    <div class="font-400">{{ item.t_label}}</div>
                                                    <div>{{ item.t_text }}</div>
                                                </div>
                                            </template>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
                <div  class="p-6 font-300  text-barnet-description">
                    <section v-if="product.product_video_resource" class="space-y-2">
                        <div class="flex justify-between items-center">
                            <h2 class="text-barnet-sub-title">Formulating with {{product.post_title}}</h2>
                            <Link class="text-barnet-description text-barnet-accent-7 italic">See Standalone Video
                            </Link>
                        </div>
                        <div class="w-full aspect-video bg-primary-600">
                            <VideoPLayer class="w-full h-full" :options="videoOptions" />
                        </div>
                    </section>
<!--                    <section class="grid grid-cols-2 mt-24">-->
<!--                        <div>-->
<!--                            <h2 class="text-barnet-sub-title">Architecture/Technology</h2>-->
<!--                            <p class="italic">-->
<!--                                BarSperse-15 is a highly purified polyglyceryl fatty acid ester synthesized with-->
<!--                                hexaglycerin and polymers of ricinoleic acid. It is an ethoxylate-free surfactant that-->
<!--                                is plant-derived. BarSperse-15 is a nonionic surfactant containing many non-reactive-->
<!--                                hydroxyl groups, therefore, it has a high affinity for inorganic pigments. See the-->
<!--                                Detailed Presentation (PDF).-->
<!--                            </p>-->
<!--                        </div>-->
<!--                        <div class="pl-20 space-y-4">-->
<!--                            <div class="w-full h-[294px] bg-primary-500">-->

<!--                            </div>-->
<!--                            <p class="italic text-barnet-accent-7">BarSperse-15 Chemical Structure</p>-->
<!--                        </div>-->
<!--                    </section>-->
                </div>
                <section class="bg-barnet-accent-6 py-4 ">
                    <div class="flex flex-col lg:flex-row items-center gap-4 justify-center">
                        <div class="flex items-center">
                            <img src="/assets/icons/icon_sample.svg" class="h-[46px] w-[46px]">
                            <p class="text-white italic max-w-2xl">
                                Interested in trying this product? Add sample to cart here. Please visit Sample Cart to submit sample request before leaving!
                            </p>
                        </div>
                        <button class="bg-white h-[36px] text-barnet-accent-7 font-300 px-4 rounded italic text-[12px]">
                            Request Sample
                        </button>
                    </div>
                </section>
                <div v-if="product?.starting_formula && product?.starting_formula?.length" class="p-6 font-300  text-barnet-description">
                    <section class="space-y-2 mt-10">
                        <div class="flex justify-between items-center">
                            <h2 class="text-barnet-sub-title">Starter Formula with {{product.post_title}}</h2>
                        </div>
                        <div class="px-6 pt-10">
                            <BarnetList route-base="show-formula" item-key="slug" :items="product?.starting_formula ?? []"/>
                        </div>
                    </section>
                </div>
            </div>
            <div v-if="product?.related_concept && product?.related_concept?.length" class="mt-20 mb-36">
                <div
                    class="mx-auto min-w-[1140px] max-w-[1140px] border-2 border-white border-opacity-25  justify-center relative  min-h-[25rem]">
                    <div class="text-center p-6">
                        <h1 class="text-barnet-sub-title text-white font-200">Related Concepts</h1>
                    </div>
                    <div class="w-full flex justify-center absolute top-[4.5rem]">

                        <BarnetCarousel auto-slide :slides="product?.related_concept ?? []"/>
                    </div>
                </div>
            </div>
        </div>
    </BarnetLayout>
</template>

<style scoped>

</style>
