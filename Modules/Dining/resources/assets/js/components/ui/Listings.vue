<template>
  <div class="col-md-3 p-1">
    <div class="trend-item rounded border overflow-hidden box-shadow position-relative">
      <!-- Restaurant Image -->
      <a
        :href="`/dining/restaurant/${restaurant?.id}`"
      >
        <div class="trend-image position-relative">
          <div
            class="card-bg-img"
            :style="{ backgroundImage: `url(${ encodeURI(restaurant?.restaurant_image || 'https://picsum.photos/id/42/300/200') })` }"
          ></div>
          <div class="color-overlay"></div>
        </div>
      </a>

      <div class="trend-content p-3 position-relative">
        <!-- Restaurant Name -->
        <div class=" d-flex flex-column">
          <small class="theme text-truncate">{{ restaurant?.street_address }}, {{ restaurant?.city }} </small>
          <a class="text-truncate w-100 fs-5" style="font-weight:550;" :href="`/dining/restaurant/${restaurant?.id}`">
            {{ restaurant?.name  }}
          </a>
        </div>

        <!-- Rating & Reservations -->
        <!-- <div class="d-flex align-items-center gap-2 mb-2">
          <div class="tooltip-main d-flex align-items-center">
            <div class="rating">
              <span
                v-for="index in 5"
                :key="index"
                class="fa fa-star"
                :class="{ checked: restaurant?.rating >= index + 1 }">
              </span>
            </div>
            <div class="tooltip-content-auto border">
              {{ restaurant?.rating > 0 ? translations?.received_ratings_from_guests?.replace(':count', restaurant?.rating) || 'Received ' + restaurant?.rating + ' ratings from guests.' : translations?.no_reviews_yet || 'No reviews yet.' }}
            </div>
          </div>
          <div class="">|</div>
          <div class="">{{ restaurant?.reservations }} {{ translations?.reservations || 'reservations' }}</div>
        </div> -->

        <!-- Discount Time Slots -->
        <div class="d-flex flex-wrap gap-2">
          <VoucherIcon v-for="(voucher, key) in restaurant.vouchers" :key="key" :voucher="voucher" />
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
  import VoucherIcon from './VoucherIcon.vue';

  defineProps({
    restaurant: Object,
    translations: Object,
  });
</script>
