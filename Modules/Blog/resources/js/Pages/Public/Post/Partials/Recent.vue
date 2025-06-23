<script setup>
import { ref, computed } from "vue";
import { Link, router, usePage } from "@inertiajs/vue3";
import Posts from "./Posts.vue";
import PostLoadingSkeleton from "../../../../Components/Public/PostLoadingSkeleton.vue";

const props = defineProps({
  posts: {
    type: Object,
    required: true,
  },
});

const items = ref(props.posts.data);

const initialUrl = usePage().url;

const canLoadMorePosts = computed(() => !!props.posts.next_page_url);

const isLoading = ref(false);

const loadMorePosts = () => {
  if (!canLoadMorePosts.value) {
    return;
  }

  isLoading.value = true;

  router.get(
    props.posts.next_page_url,
    {},
    {
      only: ["recentPosts"],
      preserveScroll: true,
      preserveState: true,
      onSuccess: () => {
        window.history.replaceState({}, "", initialUrl);

        items.value = items.value.concat(props.posts.data);
      },
      onFinish: () => {
        isLoading.value = false;
      },
    }
  );
};
</script>

<template>
  <div class="flex justify-between">
    <p class="text-xl uppercase text-gray-700">Recent Posts</p>

    <Link
      :href="route('blog.index')"
      class="flex h-8 items-center rounded bg-white px-4 text-sm uppercase text-teal-700 shadow-sm ring-1 ring-inset ring-teal-600 hover:bg-teal-50"
    >
      See all
    </Link>
  </div>

  <Posts :posts="items" />

  <template v-if="isLoading">
    <div
      class="mt-10 grid grid-cols-1 gap-x-4 gap-y-8 sm:grid-cols-2 md:grid-cols-3"
    >
      <template v-for="i in 3">
        <PostLoadingSkeleton />
      </template>
    </div>
  </template>

  <div class="mt-16 text-center" v-show="canLoadMorePosts">
    <button
      @click="loadMorePosts"
      class="inline-block rounded bg-white px-6 py-2.5 text-sm uppercase text-teal-700 shadow-sm ring-1 ring-inset ring-teal-600 hover:bg-teal-50"
    >
      See more
    </button>
  </div>
</template>
