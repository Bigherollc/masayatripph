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
        <div  class="max-w-6xl mx-auto p-8 bg-white  shadow space-y-10">
            <div class="font-semibold text-3xl text-center py-2">
                {{fieldValue.title}}
            </div>
            <div v-for="item in items" :key="item.id" class="space-y-4 border-b border-t py-10">
                <div class="flex justify-between">
                    <div class="font-400 text-3xl">
                        {{item.title}}
                    </div>
                    <div class="flex items-center gap-6">
                        <div class="flex items-center gap-2">
                            <div class="h-3 w-3 bg-barnet-accent-7"></div>
                            <span class="font-semibold">Full Time</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <div class="h-3 w-3 bg-barnet-accent-7"></div>
                            <span class="font-semibold">On-site</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <div class="h-3 w-3 bg-barnet-accent-7"></div>
                            <span class="font-semibold">{{item.location}}</span>
                        </div>
                    </div>
                </div>
                <div class="prose lg:prose-xl ">
                    <div v-html="item.content">
                    </div>
                </div>
                <div>
                    <a :href="item.apply_link" target="_blank" class="bg-barnet-accent-1 rounded py-2 px-8 text-white uppercase">
                        Learn more
                    </a>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>

</style>
