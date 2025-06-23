<script setup>
import { Link } from "@inertiajs/vue3";

defineProps({
  categories: {
    type: Array,
    required: true,
  },
  tags: {
    type: Array,
    required: true,
  },
});
</script>

<template>
  <div class="flex-grow border-l border-teal-300/50 pl-10">
    <div>
      <div class="flex items-center">
        <svg
          xmlns="http://www.w3.org/2000/svg"
          fill="none"
          viewBox="0 0 24 24"
          stroke-width="1.5"
          stroke="currentColor"
          class="size-5 text-gray-500"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            d="M2.25 12.75V12A2.25 2.25 0 0 1 4.5 9.75h15A2.25 2.25 0 0 1 21.75 12v.75m-8.69-6.44-2.12-2.12a1.5 1.5 0 0 0-1.061-.44H4.5A2.25 2.25 0 0 0 2.25 6v12a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9a2.25 2.25 0 0 0-2.25-2.25h-5.379a1.5 1.5 0 0 1-1.06-.44Z"
          />
        </svg>

        <p class="ml-2 font-semibold uppercase text-teal-700">Categories</p>
      </div>

      <ul class="mt-4 list-inside divide-y divide-gray-100">
        <li
          class="flex items-center py-2.5"
          v-for="category in categories"
          :key="category.id"
        >
          <svg
            xmlns="http://www.w3.org/2000/svg"
            viewBox="0 0 20 20"
            fill="currentColor"
            class="me-2 size-5 text-gray-500"
          >
            <path
              fill-rule="evenodd"
              d="M8.22 5.22a.75.75 0 0 1 1.06 0l4.25 4.25a.75.75 0 0 1 0 1.06l-4.25 4.25a.75.75 0 0 1-1.06-1.06L11.94 10 8.22 6.28a.75.75 0 0 1 0-1.06Z"
              clip-rule="evenodd"
            />
          </svg>

          <Link
            :href="route('blog.categories.show', category)"
            class="text-sm text-teal-700 hover:text-teal-800"
          >
            {{ category.name }}
          </Link>
        </li>
      </ul>
    </div>

    <div class="mt-16">
      <div class="flex items-center">
        <svg
          xmlns="http://www.w3.org/2000/svg"
          fill="none"
          viewBox="0 0 24 24"
          stroke-width="1.5"
          stroke="currentColor"
          class="size-5 text-gray-800"
        >
          <path
            stroke-linecap="round"
            stroke-linejoin="round"
            d="M2.25 12.75V12A2.25 2.25 0 0 1 4.5 9.75h15A2.25 2.25 0 0 1 21.75 12v.75m-8.69-6.44-2.12-2.12a1.5 1.5 0 0 0-1.061-.44H4.5A2.25 2.25 0 0 0 2.25 6v12a2.25 2.25 0 0 0 2.25 2.25h15A2.25 2.25 0 0 0 21.75 18V9a2.25 2.25 0 0 0-2.25-2.25h-5.379a1.5 1.5 0 0 1-1.06-.44Z"
          />
        </svg>

        <p class="ml-2 font-semibold uppercase text-teal-700">Hot Topics</p>
      </div>

      <ul class="mt-4 inline-flex flex-wrap gap-2">
        <li v-for="tag in tags" :key="tag.id">
          <Link
            :href="route('blog.tags.show', tag)"
            class="inline-flex items-center rounded bg-[#cce8e7] px-3 py-1 text-xs text-teal-700"
          >
            {{ tag.name }}
          </Link>
        </li>
      </ul>
    </div>
  </div>
</template>
