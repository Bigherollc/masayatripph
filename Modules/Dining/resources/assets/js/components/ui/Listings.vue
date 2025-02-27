<template>
  <div class="col-md-4 col-xl-4 p-1">
    <div class="trend-item rounded border overflow-hidden box-shadow position-relative">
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

      <div class="trend-content p-3 position-relative">
        <!-- Restaurant Name -->
        <div class=" d-flex flex-column">
          <small class="theme text-truncate"> {{ restaurant.location  }}, {{ restaurant.city  }} </small>
          <a class="text-truncate w-100 fs-5" style="font-weight:550;" :href="`/dining/${restaurant.id}`">
            {{ restaurant.name  }}
          </a>
        </div>

        <!-- Rating & Reservations -->
        <div class="d-flex align-items-center gap-2 mb-2">
          <div class="tooltip-main d-flex align-items-center">
            <div class="rating">
              <span 
                v-for="index in 5" 
                :key="index" 
                class="fa fa-star"
                :class="{ checked: restaurant.rating >= index + 1 }">
              </span>
            </div>
            <div class="tooltip-content-auto border">
              {{ restaurant.rating > 0 ? 'Received ' + restaurant.rating + ' ratings from guests.' : 'No reviews yet.' }}
            </div>
          </div>
          <div class="">|</div>
          <div class="">{{ restaurant.reservations }} reservations</div>
        </div>

        <!-- <p class="text-muted mb-1">
          ⭐ {{ restaurant.rating }} · {{ restaurant.reservations }} reservations

          !-- Price Category ($ symbols) --
          <span class="text-muted">
            <span v-for="i in restaurant.priceCategory" :key="i" class="text-warning">$</span>
            <span v-for="i in 5 - restaurant.priceCategory" :key="'gray' + i" class="text-secondary">$</span>
          </span>
        </p> -->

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
