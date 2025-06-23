<script setup>
import BarnetLayout from "./BarnetLayout.vue";
import BarnetAccordion from "../Component/Common/Section/BarnetAccordion.vue";
import BarnetSideHeader from "../Component/Common/Section/BarnetSideHeader.vue";

import {FunnelIcon} from "@heroicons/vue/24/outline/index.js";
import {computed, ref} from "vue";
import MainLayout from "./MainLayout.vue";

const props = defineProps({
    accordionItems: Array,
    pageHeader: Object,
    modelValue: Object,
  contentStyle: Object,
})

const internalValue = computed({
    set: (val) => {
        emit('update:modelValue', val);
    },
    get: () => props.modelValue,
});


const showFilter = ref(false);


</script>

<template>
    <BarnetLayout :content-style="contentStyle">
        <div class="flex relative ">
            <div class="min-w-[18rem] max-w-[18rem] hidden lg:block">
                <BarnetSideHeader
                    v-if="pageHeader"
                    :title="pageHeader?.title"
                    :description="pageHeader?.description"
                />
                <div class="mt-10">
                    <BarnetAccordion v-model="internalValue" :items="accordionItems"/>
                </div>
            </div>
            <div class="flex-grow lg:pl-6">
                <div class="p-6 lg:hidden">
                    <div class="flex justify-end">
                        <button @click="showFilter = true">
                            <FunnelIcon class="w-6 h-6"/>
                        </button>
                    </div>
                    <BarnetSideHeader
                        v-if="pageHeader"
                        :title="pageHeader?.title"
                        :description="pageHeader?.description"
                    />
                </div>
                <div>
                    <slot/>
                </div>
            </div>
            <Transition name="slide-fade">
                <div v-if="showFilter" class="lg:hidden inset-0 absolute overflow-y-auto ">
                    <div
                        class="bg-barnet-neutral-2 min-w-[18rem] max-w-[18rem] h-full px-8 shadow-lg hover:font-bold z-50 absolute">
                        <BarnetAccordion v-model="internalValue"  :items="accordionItems"/>
                    </div>
                    <div @click.stop="showFilter = false" class="h-full w-full inset-0 z-0"> </div>
                </div>
            </Transition>
        </div>
    </BarnetLayout>
</template>

<style scoped>
.slide-fade-enter-active {
    transition: all 0.3s ease-out;
}

.slide-fade-leave-active {
    transition: all 0.3s ease-out;
}

.slide-fade-enter-from,
.slide-fade-leave-to {
    transform: translateX(-18rem);
    opacity: 0;
}
</style>
