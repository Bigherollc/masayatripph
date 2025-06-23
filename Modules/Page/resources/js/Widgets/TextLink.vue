<script setup>
import {useWidgetVisibility} from "../Composables/useWidgetVisibility.js";

const props =  defineProps({
    fieldValue: Object
})
const { visible } = useWidgetVisibility(props.fieldValue?.visibility);
</script>

<template>
    <div v-if="visible" :class="[fieldValue.class]" class="shadow-xl p-4 bg-gradient-to-r from-barnet-accent-1 to-barnet-accent-5 w-full">
        <div class="mx-auto grid grid-cols-3 ">
            <div class="text-white flex gap-2 items-center">
                <img src="/assets/icons/ico_beaker_white.svg" class="h-8 aspect-square">
                <p class="text-white text-barnet-title font-400">{{ fieldValue.title }}</p>
            </div>
            <div class="col-span-2 flex items-center gap-4" >
                <div v-html="fieldValue.content" class="font-300"> </div>
                <a :href="fieldValue.link" target="_blank" class="h-8 rounded aspect-square bg-white flex justify-center items-center">
                    <i class="bi bi-chevron-right font-400"></i>
                </a>
            </div>
        </div>
    </div>
</template>

<style scoped>

</style>
