<script setup>

import {Head, usePage} from "@inertiajs/vue3";
import {computed} from "vue";

const page = computed(() => usePage().props.page)

const offers = [
    {
        icon: '/assets/icons/Featured-icon.png',
        title: 'Customized Consultations',
        description: 'We offer a hands-on, customized approach to showcasing our highly scientific ingredients, trending concepts, and starting formulas tailored to the needs of each customer.',
    },
    {
        icon: '/assets/icons/Featured-icon-1.png',
        title: 'Cutting Edge Technologies',
        description: 'We offer consciously created Bio-Active ingredients and texture creating System Formers that are globally sourced, highly scientific, unique, and well-tested.',
    },
    {
        icon: '/assets/icons/Featured-icon-2.png',
        title: 'Starting Formula Library',
        description: 'Our starting formula library contains over 100 starting formulas to showcase Barnet’s concepts, trends, and technologies. Meant to inspire, the formulas include skin care, color, sun, and hair care.',
    },
];

const experties = [
  'Expert Product Knowledge Customer Training',
  'Formula Design',
  'Scale up and Process Engineering Support',
];

const supports = [
    {
        title:'Customized Logistics',
        description: 'Our logistics program supports customers globally. We currently operate in 6 continents and over 30 countries with dedication to supporting the needs of customers regardless of location.'
    },
    {
        title:'Compliance & Regulation',
        description: 'Our ingredients are globally compliant, align with a variety of well-known industry standards, and meet individual customer requirements.'
    }
]
</script>

<template>
    <Head :title="page.title ?? 'About Us'"/>
    <div>
        <div class="bg-white">
            <div class="mx-auto max-w-6xl">
                <div class="w-full grid grid-cols-1 md:grid-cols-2 px-4 lg:px-0 py-20 gap-8">
                    <div class="space-y-2">
                        <h2 class="font-semibold text-barnet-primary">About Us</h2>
                        <h1 class="text-5xl font-bold">Our Approach</h1>
                    </div>
                    <div>
                        <p class="text-xl font-400 text-slate-600">
                            Our approach is customer focused and consultative. We are dedicated to helping customers build
                            personal care and cosmetic formulations from the ground up; from concept to manufacturing.
                        </p>
                    </div>
                </div>
            </div>
        </div>
        <div style="background: url('/assets/images/bg_feature@2x-scaled.jpg')"
             class="bg-contain bg-center bg-no-repeat py-16 pt-0 lg:p-24">
            <div class="mx-auto max-w-6xl space-y-12">
                <img src="/assets/images/Hero-Image-extended-1.png" class="w-full object-contain">
                <div class="grid grid-cols-1 md:grid-cols-3 lg:gap-8 p-8 lg:p-0">
                    <template v-for="offer in offers" :key="offer.title">
                        <div class="text-center space-y-4">
                            <div class="flex justify-center">
                                <img :src="offer.icon" class="aspect-square w-16">
                            </div>
                            <h2 class="font-semibold text-slate-900 text-lg">{{ offer.title }}</h2>
                            <p class="font-400 text-slate-700">{{ offer.description }}</p>
                        </div>
                    </template>
                </div>
            </div>
        </div>
        <div class="bg-white">
            <div class="mx-auto max-w-6xl lg:py-24 space-y-16">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-16">
                    <div>
                        <img src="/assets/images/Content-1.png" class="w-full object-contain">
                    </div>
                    <div class="flex items-center px-8 lg:px-0">
                       <div class="space-y-8">
                           <h2 class="font-bold text-3xl">Global Innovation Center</h2>
                           <p class="text-slate-700 text-lg font-400">The Global Innovation Center offers an encompassing range of laboratory services.</p>
                           <ul class="space-y-8">
                               <template v-for="item in experties" :key="item">
                                   <li>
                                       <div class="flex gap-2">
                                           <img src="/assets/icons/Check-icon.png" >
                                           <p class="ext-slate-700  font-400">{{item}}</p>
                                       </div>
                                   </li>
                               </template>
                           </ul>
                           <button class="text-white bg-barnet-accent-7 px-8 font-300 py-3 text-sm rounded">
                               Learn More
                           </button>
                       </div>
                    </div>
                </div>
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 pt-20 px-4 lg:px-0">
                    <div class="space-y-4">
                        <h1 class="text-barnet-primary text-4xl font-semibold">
                            Global Support Services
                        </h1>
                        <p class="text-xl font-400 text-slate-600">
                            With a global reach, we stand tall as a reliable partner, providing seamless, world-class service that propels businesses forward and exceeds expectations.
                        </p>
                    </div>
                    <div v-for="support in supports" :key="support.title" class="space-y-4">
                        <h2 class="font-semibold text-slate-900 text-lg">{{ support.title }}</h2>
                        <p class="font-400 text-slate-700">{{ support.description }}</p>
                    </div>
                </div>
                <div class="pt-8 pb-20">
                    <img src="/assets/images/about_map@2x.png" class="object-contain">
                </div>
            </div>
        </div>
        <div class="bg-[#D3E3E5]">
            <div class="mx-auto max-w-6xl py-16 pt-0 lg:py-24 space-y-16">
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-16">
                    <div>
                        <img src="/assets/images/Picture1.png" class="w-full object-contain">
                    </div>
                    <div class="flex items-center px-4 lg:px-0">
                        <div class="space-y-8">
                            <h2 class="font-bold text-3xl">Corporate Social Responsibility</h2>
                            <p class="text-slate-700 text-lg font-400">
                                Beyond the pursuit of beauty, lies the path of responsibility. Barnet Products is committed to conscious progress of environment sustainability and social responsibility. Barnet will make an impact through our employees, partnerships, product development and supply chain. Barnet embraces the opportunity for global participation to bring added value to customers and the world at large through the Barnet Corporate Social Responsibility (CSR) Initiative.
                            </p>

                            <button class="text-white bg-barnet-accent-7 px-8 font-300 py-3 text-sm rounded">
                                Learn More
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="bg-white">
            <div class="mx-auto max-w-6xl lg:py-24 space-y-16">
                <div class="grid grid-cols-1 md:grid-cols-3">
                    <div class="col-span-2 text-white bg-gradient-to-r from-barnet-accent-1 to-barnet-accent-9 p-16 space-y-8">
                        <h1 class="text-4xl font-semibold">
                            Join Our Team
                        </h1>
                        <p class="text-xl font-400 ">
                            Learn how Barnet does things differently. Explore more about our collaborative, employee-focused culture. We are looking for talented people like you!
                        </p>
                        <button class="text-white bg-barnet-accent-7 px-8 font-300 py-3 text-sm rounded">
                            Careers at Barnet
                        </button>
                    </div>
                    <div class="order-first lg:order-last">
                        <img src="/assets/images/Image-1.png" class="h-full w-full object-cover">
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8 lg:pt-8 p-8 pb-28 lg:p-0 ">
                    <div class="space-y-8">
                        <h1 class="text-3xl font-semibold">
                            Barnet News & Updates
                        </h1>
                        <p class="font-400 text-slate-600">
                            Subscribe for updates, insights, inspiration and ideas.
                        </p>
                    </div>
                    <div class="space-y-8">
                        <div class="flex gap-4">
                            <div class="flex-grow">
                                <input type="text" placeholder="Enter your email" class="w-full py-1 focus:ring-0 focus:outline-none focus:border-barnet-accent-5 border border-gray-300 text-lg">
                            </div>
                            <button class="text-white bg-barnet-accent-7 px-4 font-300 py-2 text-sm rounded">
                                Subscribe
                            </button>
                        </div>
                        <p class="font-400 text-slate-600">
                            We care about your data in our <a href="/privacy-policy" class="hover:underline text-barnet-primary ">privacy policy</a>.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<style scoped>

</style>
