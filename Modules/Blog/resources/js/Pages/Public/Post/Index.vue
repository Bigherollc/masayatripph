<script setup>
import { Head } from "@inertiajs/vue3";
import MainLayout from "@/Layouts/MainLayout.vue";
import PageHeading from "../../../Components/Public/PageHeading.vue";
import FeaturedPosts from "./Partials/Featured.vue";
import Trends from "./Partials/Trends.vue";
import Recent from "./Partials/Recent.vue";
import Sidebar from "../../../Components/Public/Sidebar.vue";

const props = defineProps({
  featuredPosts: {
    type: Array,
    required: false,
  },
  recentPosts: {
    type: Object,
    required: true,
  },
  trendPosts: {
    type: Array,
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
  <Head title="Blog" />

  <MainLayout>
    <PageHeading />

    <section class="container mx-auto px-10">
      <div class="grid grid-cols-1 gap-8 md:grid-cols-4">
        <div class="col-span-3 md:pr-10">
          <FeaturedPosts :posts="featuredPosts" />

          <div class="mt-16">
            <Trends :posts="trendPosts" />
          </div>

          <div class="mt-28">
            <Recent :posts="recentPosts" />
          </div>
        </div>

        <Sidebar :categories :tags />
      </div>
    </section>
  </MainLayout>
</template>
