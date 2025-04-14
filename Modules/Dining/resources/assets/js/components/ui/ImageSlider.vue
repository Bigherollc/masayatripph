<template>
  <div class="image-slider bg-white">
    <!-- Main Image -->
    <div class="main-image-container">
      <img :src="selectedImage.path" class="main-image" alt="Restaurant Image" />
    </div>

    <!-- Thumbnails Positioned on the Right -->
    <div class="thumbnail-gallery">
      <img
        v-for="(image, index) in images"
        :key="image.id"
        :src="image.path"
        :class="{ 'selected': selectedImage === image }"
        @click="selectedImage = image"
        alt="Thumbnail"
      />
    </div>
  </div>
</template>

<script setup>
  import { ref, computed } from "vue";

  const { images } = defineProps({
    images: Array, // Array of images with id, path, and is_featured
  });

  // Find the featured image or default to the first image
  const selectedImage = ref(
    images.find((image) => image.is_featured) || images[0]
  );
</script>

<style scoped>
  .image-slider {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 15px;
    margin: auto;
    padding: 20px 25px;
  }

  /* Main Image */
  .main-image-container {
    flex: 1; /* Takes most of the space */
  }

  .main-image {
    width: 100%;
    height: 450px;
    object-fit: cover;
  }

  /* Thumbnails Positioned to the Right */
  .thumbnail-gallery {
    display: flex;
    flex-direction: column; /* Stack thumbnails vertically */
    gap: 10px;
  }

  .thumbnail-gallery img {
    width: 80px;
    height: 80px;
    object-fit: cover;
    cursor: pointer;
    transition: transform 0.3s ease, border 0.3s ease;
  }

  .thumbnail-gallery img.selected {
    border: 2px solid red;
  }

  .thumbnail-gallery img:hover {
    transform: scale(1.1);
  }
</style>