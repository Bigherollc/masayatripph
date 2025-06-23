<script setup>

import BarnetCarousel from "../Component/Common/Section/BarnetCarousel.vue";
import {useWidgetVisibility} from "../Composables/useWidgetVisibility.js";
const props =  defineProps({
    fieldValue: Object
})
const slides = [
  {
    title: 'Around the Clock Aging (Epigenetics) ',
    description: 'Brighten, blur and highlight for glowing youthful skin.',
    image: '/assets/Images/img_4.png'
  },
  {
    title: 'Around the Clock Aging (Epigenetics) ',
    description: 'Brighten, blur and highlight for glowing youthful skin.',
    image: '/assets/Images/img_4.png'
  },
  {
    title: 'Around the Clock Aging (Epigenetics) ',
    description: 'Brighten, blur and highlight for glowing youthful skin.',
    image: '/assets/Images/img_4.png'
  },
  {
    title: 'Around the Clock Aging (Epigenetics) ',
    description: 'Brighten, blur and highlight for glowing youthful skin.',
    image: '/assets/Images/img_4.png'
  },
  {
    title: 'Around the Clock Aging (Epigenetics) ',
    description: 'Brighten, blur and highlight for glowing youthful skin.',
    image: '/assets/Images/img_4.png'
  },
  {
    title: 'Around the Clock Aging (Epigenetics) ',
    description: 'Brighten, blur and highlight for glowing youthful skin.',
    image: '/assets/Images/img_4.png'
  },
  {
    title: 'Around the Clock Aging (Epigenetics) ',
    description: 'Brighten, blur and highlight for glowing youthful skin.',
    image: '/assets/Images/img_4.png'
  },
];

const { visible } = useWidgetVisibility(props.fieldValue?.visibility);
</script>

<template>
    <div v-if="visible" :class="[fieldValue.class]">
        <BarnetCarousel auto-slide  :slides="slides" :auto-slide-interval="5000"/>
    </div>

</template>

<style scoped>

</style>
