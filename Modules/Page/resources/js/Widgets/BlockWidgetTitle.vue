<script setup>
import {useWidgetVisibility} from "../Composables/useWidgetVisibility.js";

const props = defineProps({
    fieldValue: Object
})
const { visible } = useWidgetVisibility(props.fieldValue?.visibility);
</script>

<template>

    <header v-if="visible" :class="[fieldValue.class]" class="text-white font-100 lg:flex items-center gap-x-44  lg:p-0 p-8 space-y-4 mb-6">
        <h2 class="text-barnet-header leading-6 uppercase font-400"> {{fieldValue['text']}} </h2>
        <div  v-html="fieldValue['description']" class="text-barnet-description leading-5 font-300 tracking-tight italic max-w-[30rem]">

        </div>
    </header>
</template>

<style scoped>


</style>
