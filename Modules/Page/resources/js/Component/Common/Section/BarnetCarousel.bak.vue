<script setup>
import {Pagination} from 'swiper/modules';

import {Swiper, SwiperSlide} from 'swiper/vue';
import 'swiper/css';
import 'swiper/css/pagination';
import 'swiper/css/autoplay';

const modules = [Pagination];

const pagination = () => {
    return {
        clickable: true,
        // renderBullet:  function (index, className)  {
        //     return '<span class="h-2 w-2 border space-x-2 mx-2">' + (index + 1) + '</span>';
        // },
    }
}

const slides = [
    {
        title: 'Around the Clock Aging (Epigenetics) ',
        description: 'Brighten, blur and highlight for glowing youthful skin.',
        image: ''
    },
    {
        title: 'Around the Clock Aging (Epigenetics) ',
        description: 'Brighten, blur and highlight for glowing youthful skin.',
        image: ''
    },
    {
        title: 'Around the Clock Aging (Epigenetics) ',
        description: 'Brighten, blur and highlight for glowing youthful skin.',
        image: ''
    },
    {
        title: 'Around the Clock Aging (Epigenetics) ',
        description: 'Brighten, blur and highlight for glowing youthful skin.',
        image: ''
    },
    {
        title: 'Around the Clock Aging (Epigenetics) ',
        description: 'Brighten, blur and highlight for glowing youthful skin.',
        image: ''
    },
    {
        title: 'Around the Clock Aging (Epigenetics) ',
        description: 'Brighten, blur and highlight for glowing youthful skin.',
        image: ''
    },
    {
        title: 'Around the Clock Aging (Epigenetics) ',
        description: 'Brighten, blur and highlight for glowing youthful skin.',
        image: ''
    },
    {
        title: 'Around the Clock Aging (Epigenetics) ',
        description: 'Brighten, blur and highlight for glowing youthful skin.',
        image: ''
    },
    {
        title: 'Around the Clock Aging (Epigenetics) ',
        description: 'Brighten, blur and highlight for glowing youthful skin.',
        image: ''
    },
];
</script>

<template>


    <Swiper
        autoplay
        :modules="modules"
        :slides-per-view="4"
        :pagination="pagination()"
    >
        <template v-for="slide in slides">
            <SwiperSlide>
                <div class="h-[380px] w-[255px] flex justify-center font-100 italic ml-4">
                    <div>
                        <img class="h-full w-full" src="/assets/images/img.png">
                        <div class="absolute bottom-0 left-0 p-8 text-white space-y-4">
                            <h2 class="text-barnet-title leading-5 tracking-wide">{{ slide.title }}</h2>
                            <p class="text-barnet-description leading-5 tracking-wide">{{ slide.description }}</p>
                        </div>
                    </div>
                </div>
            </SwiperSlide>
        </template>
    </Swiper>
</template>

<style scoped>


</style>
