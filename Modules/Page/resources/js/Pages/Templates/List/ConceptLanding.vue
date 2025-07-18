<script setup>
import {computed, onMounted, ref, watch} from "vue";
import {Head, Link, router, usePage} from "@inertiajs/vue3";
import {debounce} from "lodash";
import BlockWidgetTitle from "../../../Widgets/BlockWidgetTitle.vue";
import ConceptBook from "../../../Widgets/ConceptBook.vue";
import ListBox from "../../../Component/Common/List/ListBox.vue";
import FullWidthLayout from "../../../Layouts/FullWidthLayout.vue";
import MainLayout from "../../../Layouts/MainLayout.vue";


const accordionItems = computed(() => usePage().props.filter)
const data = computed(() => usePage().props.data)
const announcements = computed(() => usePage().props.announcements)
const request = computed(() => usePage().props.request);
const page = computed(() => usePage().props.page)
const type = computed(() => usePage().props.type)


const defaultPageHeader = {
    text: "Concepts",
    description: "A collection of globally sourced, unique, well-tested specialty bioactive ingredients for the cosmetics and personal care industries featuring a variety of technologies and modes of action."
}
const pageHeader = computed(() => {
    if (page.value.title) {
        return {
            text: page.value.title,
            description: page.value.short_description
        }
    }
})


const pageStyle = computed(() => {
    if (page.value?.bg_image_url) {
        return {
            backgroundImage: `url(${page.value.bg_image_url})`,
            backgroundRepeat: 'no-repeat',
            backgroundSize: 'cover'
        };
    }
    return page.value?.bg_color
})

const filter = ref({})
const filteredList = (data, section) => {
    if (filter.value[section]) {
        data = data.filter(item => {
            if (item.categories) {
                const parsedCategories = JSON.parse(item.categories);
                return parsedCategories.includes(parseInt(filter.value[section]));
            } else {
                return false
            }
        });
    }
    return data;
};

onMounted(() => {
    if (data.value) {
        filter.value = data.value.reduce((acc, book) => {
            if (book.sections.length > 0) {
                acc[book.title] = book.sections[0]['id'];
            }
            return acc;
        }, {});
    }


})

</script>

<template>
    <Head title="Concepts"/>
    <MainLayout>
        <div class="max-w-6xl mx-auto my-8 pt-10">
            <BlockWidgetTitle :field-value="pageHeader ?? defaultPageHeader"/>
            <section class="my-32" v-for="item in data" :key="item.title">
                <div class="mx-4 md:mx-0">
                    <h2 class="text-barnet-sub-title lg:hidden leading-7  font-300  top-8 left-6 text-white mb-12">
                        {{ item.title }} </h2>
                    <div class="mb-8 md:hidden ">
                        <ListBox class="min-w-[10rem]" :items="item.sections?.map(item=> {
                    return{
                      id: item.id,
                      label: item.title,
                    }
                  })"/>
                    </div>
                    <div
                        class="grid grid-cols-3 md:grid-cols-4 md:ml-12 lg:grid-cols-5 md:border border-white/50 md:p-6">
                        <div
                            class="h-full ml-[-5rem]  mr-[3rem]  text-white font-100 relative hidden lg:block">
                            <div class="h-full">
                                <img :src="item?.image_url ?? `/assets/images/concept_section.png`"
                                     class="w-full h-full object-cover min-h-[570px] ">
                            </div>
                            <h2 class="text-barnet-title leading-7  font-300 absolute top-8 left-6 right-4">
                                {{ item?.title }} </h2>
                        </div>
                        <div class=" border-r-2 border-white flex-col justify-between  hidden md:flex">
                            <div class="py-12">
                                <ul class="text-white space-y-6">
                                    <template v-for="section in item.sections">
                                        <li @click="filter[item?.title] = section.id"
                                            :class="{'bg-barnet-accent-3' : filter[item?.title] === section.id}"
                                            class="group text-barnet-title px-2 font-200 hover:font-300 hover:bg-barnet-accent-3 cursor-pointer relative flex justify-between items-center">
                                            <div v-html="section.title">
                                            </div>
                                            <i :class="{'!block' : filter[item?.title] === section.id}"
                                               class="bi bi-caret-right-fill text-2xl -right-[17px] absolute hidden group-hover:block"></i>
                                        </li>
                                    </template>
                                </ul>
                            </div>
                        </div>
                        <div class="col-span-3 lg:pl-8  overflow-y-auto pr-4">
                            <div class="grid grid-cols-2   md:grid-cols-4 gap-4 ">
                                <div v-for="list in filteredList(item.items,item?.title)"
                                     class="h-[300px] md:h-[189px] w-full relative cursor-pointer">
                                    <Link :href="`${page.slug}/${list.slug}`">
                                        <img :src="list.image ?? `/assets/images/default_formula.png`"
                                             class="w-full hover:scale-105 h-full object-cover">
                                        <span
                                            class="italic text-barnet-description text-white absolute bottom-2 left-4">{{
                                                list.title
                                            }}</span>
                                    </Link>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
        <slot/>
    </MainLayout>

</template>

<style>

</style>
