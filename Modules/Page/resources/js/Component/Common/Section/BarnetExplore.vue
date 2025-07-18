<script setup>
import {debounce} from "lodash";
import {router, usePage} from "@inertiajs/vue3";
import {computed} from "vue";

const page = computed(() => usePage().props.page)

defineProps({
    items: Array,
})
const handleFilter = debounce((id) => {

  router.get('/'+page.value.slug, {filter: [id]})
}, 500)
</script>

<template>
    <div class="flex justify-center items-center">
        <div>
            <div v-for="row in items" class="flex md:even:pl-[75px] even:pl-[50px] -mt-6" >
                <template v-for="item in row">
                    <button   class="h-[100px] group w-[100px] md:h-[150px] md:w-[150px] relative aspect-square" :class="{ 'cursor-auto' : item.blur}" @click="handleFilter(item.id)">
                        <img :class="{'blur-sm': item.blur,'group-hover:hidden' : !item.blur}"
                             :src="item.fill ? `/assets/shapes/hexagon_shape_fill.svg` : `/assets/shapes/hexagon_shape.svg`"
                             class="h-full w-full object-contain ">
                        <img :class="[{'blur-sm': item.blur,'group-hover:flex' : !item.blur}]"
                             :src="`/assets/shapes/hexagon_shape_solid.svg`"
                             class="h-full w-full object-contain hidden ">
                        <div v-if="!item.blur"
                             class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2">
                            <div class="flex justify-center flex-col gap-2 items-center ">
                                <img v-if="!item.fill" class="h-[43px] w-[43px] object-contain hidden md:block" :src="item.image_url"/>
                                <div :class="{'text-primary-500' : item.fill}"
                                     class="text-[12px]  group-hover:font-semibold italic text-barnet-accent-light text-center">{{ item.title }}
                                </div>
                            </div>
                        </div>
                    </button>
                </template>
            </div>
        </div>
    </div>
</template>

<style scoped>
.absolute-center {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
}
</style>
