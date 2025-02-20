<template>
  <div class="col-md-4 col-xl-4 p-1">
    <div class="trend-item rounded border overflow-hidden box-shadow position-relative">
      <!-- "Hot" Badge -->
      <span v-if="restaurant.isHot" class="badge bg-danger position-absolute top-0 start-0 m-2" style="z-index: 1;">
        Hot
      </span>

      <!-- Restaurant Image -->
      <a
        :href="`/dining/${restaurant.id}`"
      >
        <div class="trend-image position-relative">
          <div
            class="card-bg-img"
            :style="{ backgroundImage: 'url(https://masaya-staging.s3.ap-southeast-1.amazonaws.com/hotel_images/hs8SPTsNAMaMscn5NsaNR5q78QBYBbrtCgL6FsIi.jpg)' }"
          ></div>
          <div class="color-overlay"></div>
        </div>
      </a>

      <div class="card-body">
        <!-- Restaurant Name -->
        <h5 class="card-title">{{ restaurant.name }}</h5>

        <!-- Rating & Reservations -->
        <p class="text-muted mb-1">
          ⭐ {{ restaurant.rating }} · {{ restaurant.reservations }} reservations

          <!-- Price Category ($ symbols) -->
          <span class="text-muted">
            <span v-for="i in restaurant.priceCategory" :key="i" class="text-warning">$</span>
            <span v-for="i in 5 - restaurant.priceCategory" :key="'gray' + i" class="text-secondary">$</span>
          </span>
        </p>

        <!-- Discount Time Slots -->
        <div class="d-flex flex-wrap">
          <div
            v-for="discount in restaurant.discounts"
            :key="discount.time"
            class="badge bg-danger text-white p-2 m-1"
          >
            <small>{{ discount.time }}</small><br />
            <strong>{{ discount.percentage }}%</strong>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
  defineProps({
    restaurant: Object,
  });
</script>
