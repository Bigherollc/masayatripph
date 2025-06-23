<script setup>
import { Head } from "@inertiajs/vue3";
import MainLayout from "@/Layouts/MainLayout.vue";
import PageHeading from "../../../Components/Public/PageHeading.vue";
import Posts from "../Post/Partials/Posts.vue";
import Sidebar from "../../../Components/Public/Sidebar.vue";

const props = defineProps({
  category: {
    type: Object,
    required: true,
  },
  posts: {
    type: Object,
    required: true,
  },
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
  <Head :title="category.name" />

  <MainLayout>
    <PageHeading :is-breadcrumb="true" :title="category.name" />

    <section class="container mx-auto px-10">
      <div class="grid grid-cols-1 gap-8 md:grid-cols-4">
        <div class="col-span-3 md:pr-10">
          <div class="flex justify-between">
            <p class="text-xl uppercase text-gray-700">{{ category.name }}</p>
          </div>

          <Posts :posts="posts.data" />

          <div class="mt-16 text-center">
            <a
              href="#"
              class="inline-block rounded bg-white px-6 py-2.5 text-sm uppercase text-teal-700 shadow-sm ring-1 ring-inset ring-teal-600 hover:bg-teal-50"
            >
              See more
            </a>
          </div>
        </div>

        <Sidebar :categories :tags />
      </div>
    </section>
  </MainLayout>
</template>
