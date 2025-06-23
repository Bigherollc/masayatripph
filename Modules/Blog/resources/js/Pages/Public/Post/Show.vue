<script setup>
import { Head, Link } from "@inertiajs/vue3";
import MainLayout from "@/Layouts/MainLayout.vue";
import PageHeading from "../../../Components/Public/PageHeading.vue";
import Sidebar from "../../../Components/Public/Sidebar.vue";
import MemberExclusive from "../../../Components/Public/MemberExclusive.vue";

import { useAuth } from "../../../Composables/use-auth.js";
import { formatDate } from "../../../Utils/format-date.js";

import { EyeIcon } from "@heroicons/vue/24/solid";

const props = defineProps({
  post: {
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

const auth = useAuth();

const memberExclusive = !auth.value;
</script>

<template>
  <Head :title="post.title" />

  <MainLayout>
    <PageHeading :is-breadcrumb="true" :title="post.title" />

    <section class="container mx-auto px-10">
      <div class="grid grid-cols-1 gap-8 md:grid-cols-4">
        <div class="col-span-3 space-y-10 md:pr-10">
          <div>
            <Link
              :href="route('blog.posts.edit', post)"
              class="inline-block mb-2 rounded-md border px-3 py-2 text-sm font-semibold shadow-sm border-gray-400 text-gray-600 hover:border-gray-500 focus-visible:outline-gray-600 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2"
              v-if="auth && auth.role == 'Super Admin'"
            >
              Edit Post
            </Link>

            <h1 class="text-4xl text-gray-700">
              {{ post.title }}
            </h1>

            <div class="mt-4 flex items-center space-x-2">
              <p class="text-blue-900 text-sm font-medium">
                {{ post.author?.name ?? "-" }}
              </p>

              <span class="text-gray-400">|</span>

              <p class="text-gray-700 text-sm font-medium">
                {{ formatDate(post.created_at, "MMM D YYYY - h:mm a") }}
              </p>

              <span class="text-gray-400">|</span>

              <EyeIcon class="size-4 text-gray-500" />

              <span class="text-gray-700 text-sm">{{ post.views }} views</span>
            </div>
          </div>

          <img :src="post.featured_image_path" class="w-full rounded" />

          <div
            class="relative"
            :class="{
              'max-h-[100px] overflow-hidden': memberExclusive,
            }"
          >
            <p
              :class="{
                'after:absolute after:inset-0 after:bg-gradient-to-b after:from-transparent after:to-white after:content-[\'\']':
                  memberExclusive,
              }"
              v-html="post.body"
            ></p>
          </div>

          <MemberExclusive v-show="memberExclusive" />
        </div>

        <Sidebar :categories :tags />
      </div>
    </section>
  </MainLayout>
</template>
