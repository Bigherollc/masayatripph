<script setup>
import { Link } from "@inertiajs/vue3";
import Carousel from "primevue/carousel";

const props = defineProps({
  posts: {
    type: Array,
    required: false,
  },
});
</script>

<template>
  <Carousel
    :value="posts"
    :numVisible="1"
    :numScroll="1"
    :autoplayInterval="4000"
  >
    <template #item="slotProps">
      <Link :href="route('blog.show', slotProps.data)">
        <img
          :src="slotProps.data?.featured_image_path"
          :alt="slotProps.data.title"
          class="w-full h-44 md:h-96 object-cover object-center rounded-md"
        />
      </Link>

      <p class="mt-4">
        <span
          v-for="(category, index) in slotProps.data?.categories"
          :key="category.id"
        >
          <Link
            :href="route('blog.categories.show', category)"
            class="hover:underline hover:underline-offset-4"
          >
            {{ category.name }}
          </Link>

          <span v-if="index < slotProps.data.categories.length - 1">, </span>
        </span>
      </p>

      <h1
        class="text-2xl text-teal-600 hover:underline hover:underline-offset-4"
      >
        <Link :href="route('blog.show', slotProps.data)">
          {{ slotProps.data?.title }}
        </Link>
      </h1>

      <p class="mt-4 line-clamp-3" v-html="slotProps.data?.body"></p>
    </template>
  </Carousel>
</template>
