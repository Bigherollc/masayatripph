<script setup>

import {computed, onBeforeUnmount, onMounted, ref, watch} from "vue";
import BarnetButton from "../Form/BarnetButton.vue";

const props = defineProps({
  autoSlideInterval: {
    type: Number,
    default: 3500,
  },
  slidesPerView: {
    type: Number,
    default: 4,
  },
  autoSlide: {
    type: Boolean,
    default: false,
  },
  slides: {
    type: Array,
    required: true,
    default: [],
  },
  slidesRows: {
    type: Number,
    default: 1,
    max: 2,
  },
  height: {
    type: Number,
    default: 380,
  },
  description: {
    type: Boolean,
    default: true,
  },
  customClass: String,
  slidesPerViewSm: Number,
  slidesPerViewMd: Number,
})


const slide_width = computed(() => {
  if (props.slidesPerViewSm && screenSize.value === 'sm') {
    return 100 / props.slidesPerViewSm
  } else if (props.slidesPerViewMd && screenSize.value === 'md') {
    return 100 / props.slidesPerViewMd
  }
  return 100 / props.slidesPerView;
})

const curr = ref(0);

const next = () => {
  if (curr.value < groupedItems().length - props.slidesPerView) {
    curr.value += 1;
    return;
  }
  if (curr.value >= groupedItems().length - props.slidesPerView) {
    curr.value = 0;

  }

}
const prev = () => {
  if (curr.value > 0) {
    curr.value -= 1;
  } else {
    curr.value = groupedItems().length - props.slidesPerView - 1;
  }
}

const paginationClick = (index) => {
  curr.value = index;
}

const groupedItems = () => {
  if (props.slidesRows === 2) {
    const groups = [];
    for (let i = 0; i < props.slides.length; i += 2) {
      groups.push(props.slides.slice(i, i + 2));
    }
    return groups;
  }
  return props.slides;
}

const pageWidth = ref(0)

const onResize = () => {
  pageWidth.value = window.innerWidth
}

onMounted(() => {
  if (props.autoSlide && props.slides.length > props.slidesPerView) {
    setInterval(next, props.autoSlideInterval)
  }
  pageWidth.value = window.innerWidth;
  window.addEventListener('resize', onResize)
})

onBeforeUnmount(() => {
  window.removeEventListener('resize', onResize);
})

const screenSize = computed(() => {
  if (pageWidth.value <= 375) {
    return 'sm';
  } else if (pageWidth.value <= 768) {
    return 'md';
  } else {
    return 'lg';
  }
})


</script>

<template>
  <div class="flex flex-col  w-full">
    <div v-if="slides.length" class="w-full overflow-x-hidden ">
      <div class="flex transition-transform ease-in-out duration-700 h-full "
           :style="{transform: `translateX(-${curr *(slide_width)}%)`}"
           :class="[{'!justify-center' : slides.length < 4 && slidesPerView !== 1},customClass]"
      >
        <template v-for="slide in groupedItems()">
          <div v-if="slidesRows === 2"
               :style="{minWidth: `${slide_width}%`,maxWidth: `${slide_width}%`,minHeight: `${height/slidesRows}px`}"
               :class="[' font-100 italic px-2 flex flex-col gap-y-4']">
            <template v-for="item in slide">
              <div class="relative">
                <img class="w-full h-full object-cover"
                     :src="item.image_url ??  '/assets/images/default_formula.png'">
                <div class="absolute bottom-0 left-0 p-4 text-white">
                  <p class="text-barnet-description leading-5">{{ item.title }}</p>
                </div>
                <div v-if="item.content" class="absolute bottom-0 left-0 top-0 right-0"
                     v-html="item.content"></div>
              </div>
            </template>
          </div>
          <div v-else-if="slidesPerView === 1"
               :style="{minWidth: `${slide_width}%`,maxWidth: `${slide_width}%`,minHeight: '250px'}"
               :class="['relative font-100 italic px-2 overflow-hidden cursor-pointer  ']">
            <div class="relative overflow-hidden h-full">
              <img v-if="slide.image" class="w-full h-full object-cover hover:scale-105"
                   :src="slide.image ?? `/assets/images/default_formula.png`">
              <div
                  class="absolute w-full  h-[13rem] bottom-0 left-0 bg-gradient-to-t   from-primary-600 to-white/0"></div>
              <div class="absolute h-full top-0 left-0 flex flex-col  p-6 text-white space-y-4">
                <div>
                  <button v-if="slide.alert_banner"
                          :style="{backgroundColor: slide.alert_background_color}"
                          class="px-6 py-2 text-sm rounded text-white uppercase font-400">
                    {{ slide.alert_banner }}
                  </button>
                </div>
                <div class="flex-grow"></div>
                <div>
                  <h2 class="text-barnet-title leading-5 font-200 ">{{ slide.title }}</h2>
                  <p v-if="slide.body" class="text-barnet-description line-clamp-3 leading-5 mt-3 max-w-lg"
                     v-html="slide.body"></p>
                  <div v-if="slide.button_text" class="pt-4">
                    <a :href="slide.cta_url" target="_blank">
                      <BarnetButton :class="['font-400 px-4',{'bg-white !text-primary-600' : slide.button_type === 'solid' }]">
                          {{ slide.button_text }}
                      </BarnetButton>
                    </a>
                  </div>
                </div>
                <button v-if="slide.button"
                        class="bg-white px-4 py-2 text-sm rounded text-barnet-primary uppercase font-300">
                  See the
                  collection
                </button>
              </div>
            </div>

          </div>
          <div v-else
               :style="{minWidth: `${slide_width}%`,maxWidth: `${slide_width}%`,height: `${height/slidesRows}px`}"
               :class="['relative font-100 italic px-2 overflow-hidden cursor-pointer  ']">
            <img v-if="slide.image" class="w-full h-full object-cover hover:scale-105"
                 :src=" slide.image ?? `/assets/images/default_formula.png`">

            <div class="absolute bottom-0 left-0 p-8 text-white ">
              <h2 class="text-barnet-title leading-5 font-200 ">{{ slide.title }}</h2>
              <p class="text-barnet-description line-clamp-2 leading-5 mt-3" v-if="description"
                 v-html="slide.description"></p>
            </div>
            <div v-if="slide.content" class="absolute bottom-0 left-0 top-0 right-0"
                 v-html="slide.content"></div>
          </div>

        </template>
      </div>
    </div>
    <div v-if="groupedItems().length > slidesPerView" class="flex justify-center my-6 w-full ">
      <div class="flex items-center gap-5">
        <button @click="prev" class="w-[10px] h-[10px] disabled:opacity-20">
          <img src="/assets/icons/chevron_left.svg "/>
        </button>
        <div class="flex gap-4">
          <button v-for="index in ( groupedItems().length - slidesPerView + 1)"
                  @click="paginationClick(index-1)"
                  :class="{'bg-white' : curr === index-1}"
                  class="w-[10px] h-[10px] border">
          </button>
        </div>
        <button @click="next" class="w-[10px] h-[10px]">
          <img src="/assets/icons/chevron_right.svg"/>
        </button>
      </div>
    </div>
  </div>
</template>

<style scoped>

</style>
