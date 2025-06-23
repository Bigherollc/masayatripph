<script setup>
import {useWidgetVisibility} from "../Composables/useWidgetVisibility.js";

const props = defineProps({
    items: Object,
    fieldValue: Object
})

const {visible} = useWidgetVisibility(props.fieldValue?.visibility);
</script>

<template>
    <div v-if="visible" :class="[fieldValue.class]">
        <div class="border relative h-[33rem]">
            <div class="col-span-3 absolute -top-8 md:pl-8 max-h-[37rem] overflow-y-auto pr-4">
                <div class="grid grid-cols-2  md:grid-cols-7 gap-4 ">
                    <div v-for="item in items" class="h-[300px] md:h-[189px] w-full relative cursor-pointer">
                        <img v-if="item.image_url" :src="item.image_url" class="w-full hover:scale-105 h-full object-cover">
                        <span class="italic text-barnet-description text-white absolute bottom-2 left-4">{{
                                item.title
                            }}</span>
                    </div>
                </div>
            </div>
        </div>


    </div>
</template>

<style scoped>

</style>
