<script setup>
import {Link, usePage} from '@inertiajs/vue3'
import {computed, ref} from 'vue'
import BaseInput from "@/Components/Forms/BaseInput.vue";
import {Bars3Icon, XMarkIcon, MagnifyingGlassIcon} from '@heroicons/vue/20/solid'

const mainMenu = ref(false)
const topMenu = ref(false)
const searchField = ref(false)

const closeAll = () => {
    mainMenu.value = false;
    topMenu.value = false;
    searchField.value = false;
}

const main_menu = computed(() => {
    return usePage().props.menu?.main?.active_elements?.filter(item => item.visible).map(menu => {
        return {
            label: menu.label,
            to: menu.url,
        }
    })
})
const top_menu = computed(() => {
    return usePage().props.menu?.top?.active_elements?.map(menu => {
        return {
            label: menu.label,
            to: menu.url,
            icon: `${menu.metadata?.icon?.prefix} fa-${menu.metadata?.icon?.iconName}`
        }
    })
})
const footer_menu = computed(() => usePage().props.menu?.bottom ?? [])

const main_links = [
    {label: 'CONCEPTS', to: 'concepts.index'},
    {label: 'ACTIVES', to: 'actives.index'},
    {label: 'SYSTEMS', to: 'systems.index'},
    {label: 'FORMULA', to: 'formulas.index'},
    {label: 'RESOURCES', to: 'resources.index'},
]
const top_links = [
    {icon: '/assets/icons/ico_beaker.svg', label: 'Global Innovation', to: ''},
    {icon: '/assets/icons/Shape.svg', label: 'Social Responsibility', to: ''},
    {icon: '/assets/icons/ico_account.svg', label: 'Mark James', to: ''},
    {icon: '/assets/icons/ico_sample.svg', label: 'Samples', to: ''},
]


</script>

<template>
    <div v-if="topMenu || searchField || mainMenu" @click="closeAll" class="inset-0 fixed  top-28"
         style="z-index: 50">

    </div>
    <nav class="bg-gradient-to-tr font-sans  from-barnet-neutral-2 from-50% to-barnet-neutral-1 fixed w-full z-50">
        <div class="max-w-6xl px-3 py-2 mx-auto flex justify-between items-center h-18">
            <div class="py-4 px-4 lg:px-0">
                <img class="h-[20px] w-auto" src="/assets/images/logo/logo-barnet.svg"/>
            </div>
            <div v-if="top_menu && top_menu.length" class="h-full hidden md:block px-2">
                <ul class="flex items-center gap-4 text-barnet-description h-full">
                    <li v-for="link in top_menu"
                        :class="['flex item-center hover:bg-barnet-accent-3  h-10 px-3 cursor-pointer']">
                        <!--                        <img class="h-6 w-auto" :src="link.icon"/>-->
                        <Link :href="link.to" class="flex gap-3 items-center  ">
                            <i class="h-6 w-auto text-white text-xl pt-1" :class="[link.icon]"/>
                            <span class="text-white font-300">{{ link.label }}</span>
                        </Link>
                    </li>

                    <li class="flex gap-3 ml-4 cursor-pointer text-white">
                        <button @click="searchField = !searchField">
                            <MagnifyingGlassIcon class="w-6 h-6"/>
                        </button>
                    </li>
                </ul>
            </div>
            <div class="md:hidden flex justify-end items-center gap-2 text-white">
                <button @click="searchField = !searchField">
                    <MagnifyingGlassIcon class="w-6 h-6"/>
                </button>
                <button @click="topMenu = !topMenu" class="p-2">
                    <XMarkIcon v-if="topMenu" class="w-6 h-6 text-white"/>
                    <Bars3Icon v-else class="w-6 h-6"/>
                </button>
            </div>
        </div>
        <Transition name="slide-fade">
            <div v-if="topMenu">
                <div class="px-6 py-4 text-white">
                    <ul class="w-ful">
                        <template v-for="link in top_menu" :key="link.label">
                            <li class="w-full ">

                                <Link @click="topMenu = false" :href="link.to"
                                      class="py-2 flex gap-4  text-white italic">
                                    <i class="h-6 w-auto text-white text-xl pt-1" :class="[link.icon]"/>
                                    <span> {{ link.label }}</span>
                                </Link>
                            </li>
                        </template>
                    </ul>
                </div>
            </div>
        </Transition>
        <div v-if="main_menu && main_menu.length" class="bg-barnet-primary">
            <div class="max-w-6xl mx-auto text-white font-200 text-barnet-description  ">
                <div class="hidden md:flex gap-4 ">
                    <template v-for="link in main_menu" :key="link.label">
                        <Link :href="link.to"
                              :class="[{'!bg-barnet-accent-2x !font-300x':route().current(link.to) || route().current(link.to.replace('index','show'))},'hover:bg-barnet-accent-1 text-base uppercase font-300 px-3 py-3'] ">
                            {{ link.label }}
                        </Link>
                    </template>
                </div>
                <div class="md:hidden">
                    <button @click="mainMenu = !mainMenu" class="p-2">
                        <XMarkIcon v-if="mainMenu" class="w-6 h-6"/>
                        <Bars3Icon v-else class="w-6 h-6"/>
                    </button>
                </div>
            </div>
        </div>
        <Transition name="slide-fade">
            <div v-if="mainMenu">
                <div class="px-6 py-4 text-white">
                    <ul class="w-ful">
                        <template v-for="link in main_menu" :key="link.label">
                            <li class="w-full ">
                                <Link @click="mainMenu = false" :href="link.to" class="py-2 block text-white italic">
                                    {{ link.label }}
                                </Link>
                            </li>
                        </template>
                    </ul>
                </div>
            </div>
        </Transition>
        <Transition name="slide-fade-down">
            <div v-if="searchField" class="pt-2 lg:px-16 px-2">
                <BaseInput placeholder="Search here" custom-class="pb-0 mb-0 max-w-6xl mx-auto" class="group">
                    <template #append>
                        <button class="hidden  group-focus:block group-hover:block">
                            <XMarkIcon class="h-6 w-6 mr-2"/>
                        </button>
                    </template>
                    <template #prepend>
                        <button>
                            <MagnifyingGlassIcon class="h-6 w-6 ml-2"/>
                        </button>
                    </template>
                </BaseInput>
            </div>
        </Transition>

    </nav>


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

.slide-fade-down-enter-active {
    transition: all 0.3s ease-out;
}

.slide-fade-down-leave-active {
    transition: all 0.3s ease-out;
}

.slide-fade-down-enter-from,
.slide-fade-down-leave-to {
    transform: translateX(-5rem);
    opacity: 0;
}
</style>
