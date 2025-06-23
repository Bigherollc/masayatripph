<script setup>
import { Link } from "@inertiajs/vue3";
import { useAuth } from "../../../../Composables/use-auth.js";

const props = defineProps({
  posts: {
    type: Array,
    required: true,
  },
});

const auth = useAuth();

const memberExclusive = !auth.value;
</script>

<template>
  <div
    class="mt-10 grid grid-cols-1 gap-x-4 gap-y-8 sm:grid-cols-2 md:grid-cols-3"
  >
    <div v-for="post in posts" :key="post.id">
      <div class="relative">
        <Link :href="route('blog.show', post)">
          <img
            :src="post.featured_image_path"
            class="h-44 w-full rounded object-cover"
          />
        </Link>

        <div
          class="absolute right-0 top-0 rounded-bl bg-teal-500 p-2"
          v-show="memberExclusive"
        >
          <svg
            xmlns="http://www.w3.org/2000/svg"
            class="size-5 text-white shadow"
            viewBox="0 0 448 512"
            fill="currentColor"
          >
            <path
              d="M144 144v48H304V144c0-44.2-35.8-80-80-80s-80 35.8-80 80zM80 192V144C80 64.5 144.5 0 224 0s144 64.5 144 144v48h16c35.3 0 64 28.7 64 64V448c0 35.3-28.7 64-64 64H64c-35.3 0-64-28.7-64-64V256c0-35.3 28.7-64 64-64H80z"
            />
          </svg>
        </div>

        <p class="mt-2 text-sm">
          <span
            v-for="(category, index) in post?.categories"
            :key="category.id"
          >
            <Link
              :href="route('blog.categories.show', category)"
              class="hover:underline hover:underline-offset-4"
            >
              {{ category.name }}
            </Link>

            <span v-if="index < post.categories.length - 1">, </span>
          </span>
        </p>

        <h1
          class="mt-2 text-base text-teal-600 hover:underline hover:underline-offset-4"
        >
          <Link :href="route('blog.show', post)">
            {{ post.title }}
          </Link>
        </h1>
      </div>
    </div>
  </div>
</template>
