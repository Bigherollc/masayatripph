<script setup>
const props = defineProps({
  post: {
    type: Object,
    required: true,
  },
});
</script>

<template>
  <div>
    <p class="text-sm font-medium">Barnet</p>

    <p class="text-sm text-gray-700">
      <span class="text-gray-500">domain.com</span>
      >
      {{ post.slug }}
    </p>

    <div class="mt-4">
      <p class="text-xl text-primary-500 mb-0">
        {{ post.title }}
      </p>

      <p class="text-gray-600 mb-0">{{ post.seo_description }}</p>
    </div>
  </div>
</template>
