<script setup>
import ListBox from "../../../../Component/Common/List/ListBox.vue";
import {computed, onMounted, ref} from "vue";
import {Link, usePage} from '@inertiajs/vue3'

const page = computed(()=>usePage().props.page)

const props = defineProps({
    data: Object,
    section: String,
    list: Array,
})

const filter = ref(null)

const filterList = (id) =>{
    filter.value = id;
}

const filteredList = computed(() => {
    let data = props.list;
    if (filter.value) {
        data = data.filter(item => {
            if (item.categories) {
                const parsedCategories = JSON.parse(item.categories);
                return parsedCategories.includes(parseInt(filter.value));
            }else{
                return false
            }
        });
    }
    return data;
});


</script>

<template>
    <div class="mx-4 md:mx-0">
        <h2 class="text-barnet-sub-title lg:hidden leading-7  font-100  top-8 left-6 text-white mb-12">
            {{ section?.title }} </h2>
        <div class="mb-8 md:hidden mx-4">
            <ListBox class="min-w-[10rem]" :items="data?.map(item=> {
        return{
          id: item.id,
          label: item.title,
        }
      })"/>
        </div>
        <div class="grid grid-cols-3 md:grid-cols-4 ml-12 lg:grid-cols-5 md:border border-white/50 md:p-6">
            <div
                class="h-full ml-[-5rem] mr-[3rem]  text-white font-100 relative hidden lg:block">
                <div>
                    <img :src="section?.image_url ?? `/assets/images/concept_section.png`"
                         class="w-full h-full object-cover min-h-[570px] ">
                </div>
                <h2 class="text-barnet-title leading-7  font-100 absolute top-8 left-6 right-4">
                    {{ section?.title }} </h2>
            </div>
            <div class=" border-r-2 border-white flex-col justify-between  hidden md:flex">
                <div class="py-12">
                    <ul class="text-white space-y-6">
                        <template v-for="item in data">
                            <li @click="filterList(item.id)" :class="{'bg-barnet-accent-3' : filter === item.id}" class="group text-barnet-title px-2 hover:font-300 hover:bg-barnet-accent-3 cursor-pointer relative flex justify-between items-center">
                                <div v-html="item.title">
                                </div>
                                <i :class="{'!block' : filter === item.id}" class="bi bi-caret-right-fill text-2xl -right-[17px] absolute hidden group-hover:block"></i>
                            </li>
                        </template>
                    </ul>
                </div>
                <!--        <div>-->
                <!--          <BarnetButton class="max-w-24">See All</BarnetButton>-->
                <!--        </div>-->
            </div>
            <div class="col-span-3 md:pl-8 max-h-[37rem] overflow-y-auto pr-4">
                <div class="grid grid-cols-2  md:grid-cols-4 gap-4 ">
                    <div v-for="item in filteredList" class="h-[300px] md:h-[189px] w-full relative cursor-pointer">
                        <Link :href="`${page.slug}/${item.slug}`">
                            <img :src="item.image ?? `/assets/images/default_formula.png`" class="w-full hover:scale-105 h-full object-cover">
                            <span class="italic text-barnet-description text-white absolute bottom-2 left-4">{{
                                    item.title
                                }}</span>
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>

</style>
