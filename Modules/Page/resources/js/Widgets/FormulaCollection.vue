<script setup>
import BarnetCarousel from "../Component/Common/Section/BarnetCarousel.vue";
import {computed} from "vue";
import {usePage} from "@inertiajs/vue3";
import {useWidgetVisibility} from "../Composables/useWidgetVisibility.js";

const props = defineProps({
    items: Object,
    fieldValue: Object
})

const { visible } = useWidgetVisibility(props.fieldValue?.visibility);

</script>

<template>
    <section :class="[fieldValue.class]" v-if="visible" class="lg:mt-[7rem] mb-[8rem] space-y-6">
        <div class="grid lg:grid-cols-3 lg:border border-white border-opacity-25 lg:h-[18rem] ">
            <div class="p-8 space-y-6">
                <h1 class="text-barnet-sub-title text-white font-200">{{fieldValue.title}}</h1>
                <div class="text-barnet-description font-300 leading-5 italic text-white" v-html="fieldValue.content"></div>
            </div>
            <div class="col-span-2 lg:relative ">
                <div class="w-full flex justify-center lg:absolute lg:-mt-[3rem]">
                    <BarnetCarousel
                        v-if="items.length"
                        auto-slide
                        :slides-per-view-md="3"
                        :slides-per-view-sm="2"
                        :slides-per-view="4"
                        :slides-rows="2"
                        :slides="items"/>
                </div>
            </div>
        </div>
    </section>
</template>

<style scoped>

</style>
