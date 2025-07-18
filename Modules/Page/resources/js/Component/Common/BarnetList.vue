<script setup>
import {Link} from "@inertiajs/vue3";


defineProps({
  items: Array,
  link: String,
  slug: String,

})
</script>

<template>
  <ul class="font-300">
    <li v-for="item in items" :key="item.title" class="mb-10 flex gap-6">
      <div v-if="item.icon_url" class="min-w-[90px] min-h-[90px] max-w-[90px] max-h-[90px]">
        <img :src="item.icon_url ?? '/assets/Images/default.png'" class="object-contain w-full h-full"
             :alt="item.title">
      </div>
     <div>
       <Link :href="`/${slug}/${item.slug}`">
         <div class="flex text-barnet-accent-5 gap-2 items-center hover:underline ">
           <h1 class=" text-barnet-title font-300 italic" v-html="item.title "></h1>
           <i v-if="item.product_area === 'global'" class="bi bi-globe text-barnet-accent-5"></i>
         </div>
       </Link>
       <p class="italic text-barnet-description font-300 tracking-wider leading-5 max-w-[50rem]"
          v-html="item.description"></p>
     </div>
    </li>
  </ul>
</template>

<style scoped>

</style>
