<script setup>
import { Link } from "@inertiajs/vue3";
import Posts from "./Posts.vue";

const props = defineProps({
  posts: {
    type: Array,
    required: true,
  },
});
</script>

<template>
  <div class="flex justify-between">
    <p class="text-xl uppercase text-gray-700">New in Trends</p>

    <Link
      :href="route('blog.categories.show', 'trends')"
      class="flex h-8 items-center rounded bg-white px-4 text-sm uppercase text-teal-700 shadow-sm ring-1 ring-inset ring-teal-600 hover:bg-teal-50"
    >
      See all
    </Link>
  </div>

  <Posts :posts />
</template>
