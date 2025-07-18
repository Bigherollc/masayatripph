<script setup>

import BarnetButton from "../../../../Component/Common/Form/BarnetButton.vue";
import Video from "./Video.vue";
import {computed, ref} from "vue";
const props = defineProps({
    data: Object,
    section: Object,
    list: Array,
    fieldValue: Object,
})

const showMore = ref(false)


</script>

<template>

<section v-if="data && data.length"  :class="[{'lg:h-[19rem]' : !showMore}]" class="p-6 bg-barnet-accent-light mb-12  overflow-hidden">
    <div class="flex items-center justify-between">
        <div>
            <h2 v-if="section" class="text-barnet-sub-title ">{{section.title}}</h2>
            <h2 v-else-if="fieldValue && fieldValue.title" class="text-barnet-sub-title ">{{fieldValue.title}}</h2>
        </div>
        <BarnetButton v-if="data.length > 3" @click="showMore = !showMore" dark>{{showMore ? 'See Less' : 'See More'}}</BarnetButton>
    </div>
    <div class="grid md:grid-cols-3 mt-6 gap-4">
        <div v-for="video in props.data" class="space-y-2 mb-4">
            <Video :data="video"/>
        </div>
    </div>
</section>
</template>

<style scoped>

</style>
