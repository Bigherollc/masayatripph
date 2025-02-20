<template>
  <div class="container my-4 position-relative" @click="closeHours">
    <div class="row">
      <!-- Left: Image Gallery -->
      <div class="col-md-7">
        <div class="main-image mb-3">
          <img :src="restaurant.featuredImage" class="img-fluid rounded shadow" alt="Featured Dish" />
        </div>
        <div class="thumbnail-gallery d-flex gap-2">
          <img 
            v-for="(image, index) in restaurant.images" 
            :key="index" 
            :src="image" 
            class="img-thumbnail rounded" 
            @click="restaurant.featuredImage = image" 
            alt="Thumbnail" 
          />
        </div>
      </div>

      <!-- Right: Restaurant Info -->
      <div class="col-md-5">
        <div class="card shadow-sm p-3">
          <img :src="restaurant.featuredImage" class="card-img-top rounded" alt="Restaurant Image" />
          <div class="card-body">
            <!-- Restaurant Name -->
            <h4 class="fw-bold">{{ restaurant.name }}</h4>
            <p class="text-muted">{{ restaurant.address }}</p>

            <!-- Cuisine Type and Price Range -->
            <p>
              <span class="badge bg-warning text-dark">{{ restaurant.location }}</span>
              · <span class="badge bg-light text-dark">{{ restaurant.cuisine }}</span>
              · 
              <span v-for="i in restaurant.priceCategory" :key="i" class="text-warning">$</span>
              <span v-for="i in 5 - restaurant.priceCategory" :key="'gray' + i" class="text-secondary">$</span>
            </p>

            <!-- Opening Hours Dropdown -->
            <div class="mb-3 position-relative">
              <button class="btn btn-outline-secondary dropdown-toggle" type="button" @click.stop="toggleHours">
                Opening Hours
              </button>

              <!-- Floating Opening Hours Tooltip -->
              <div v-if="showHours" class="opening-hours-tooltip shadow-lg p-3 bg-white rounded">
                <h6 class="text-center mb-2">Opening Hours</h6>
                <ul class="list-unstyled mb-0">
                  <li v-for="(hours, day) in restaurant.openingHours" :key="day">
                    <strong>{{ day }}:</strong> {{ hours }}
                  </li>
                </ul>
              </div>
            </div>

            <!-- Guest & Date Selection -->
            <div class="row g-2 mb-3">
              <div class="col">
                <InputNumber
                  v-model="guests"
                  inputId="guests"
                  mode="decimal"
                  showButtons
                  :min="1"
                  :max="18"
                  fluid
                  />
              </div>
              <div class="col">
                <DatePicker
                  v-model="selectedDate"
                  :minDate="minDate"
                  selectionMode="range"
                  dateFormat="MM d yy"
                  :manualInput="false"
                  class="w-100"
                  placeholder="Select Dates"
                />
              </div>
            </div>

            <!-- Discount Time Slots -->
            <div class="d-flex flex-wrap gap-2">
              <div
                v-for="discount in restaurant.discounts"
                :key="discount.time"
                class="discount-badge bg-danger text-white p-2 text-center rounded"
              >
                <small>{{ discount.time }}</small><br />
                <strong>{{ discount.percentage }}%</strong>
              </div>
            </div>

          </div>
        </div>
      </div>

    </div>
  </div>
</template>
  
<script setup>
  import { ref } from "vue";
  import DatePicker from 'primevue/datepicker';

  const guests = ref(2);
  const selectedDate = ref(new Date().toISOString().slice(0, 10));
  const showHours = ref(false);
  const restaurant = ref({
    name: "Crossroads Buffet @ Singapore Marriott Tang Plaza Hotel",
    address: "320 Orchard Road, Singapore",
    location: "Orchard",
    cuisine: "Buffet",
    priceCategory: 4,
    featuredImage: "https://masaya-staging.s3.ap-southeast-1.amazonaws.com/hotel_images/hs8SPTsNAMaMscn5NsaNR5q78QBYBbrtCgL6FsIi.jpg",
    images: [
      "https://masaya-staging.s3.ap-southeast-1.amazonaws.com/hotel_images/x7ouh4PpuoscJHqyeuYmhOanvXw6V9UfaPKrcHyn.jpg",
      "https://masaya-staging.s3.ap-southeast-1.amazonaws.com/hotel_images/rFC18tz0Q1hacCppSUUXQXlrPGAMrrbyYSJWXEHA.jpg",
      "https://masaya-staging.s3.ap-southeast-1.amazonaws.com/hotel_images/p1na7UmIow8zvVsvHprBOBGPa2h95iXSaYshtmhS.jpg",
      "https://masaya-staging.s3.ap-southeast-1.amazonaws.com/hotel_images/sRRJ6AmvFguffdMw00tAAWQRXMKpOiqGu3z47q24.jpg",
      "https://masaya-staging.s3.ap-southeast-1.amazonaws.com/hotel_images/HujY6TktwNqXKtMLTixt9hQbX0D2OuL7qwaBA5jf.jpg",
    ],
    openingHours: {
      Monday: "11:00 AM - 10:00 PM",
      Tuesday: "11:00 AM - 10:00 PM",
      Wednesday: "11:00 AM - 10:00 PM",
      Thursday: "11:00 AM - 10:00 PM",
      Friday: "11:00 AM - 11:00 PM",
      Saturday: "10:00 AM - 11:00 PM",
      Sunday: "10:00 AM - 10:00 PM",
    },
    discounts: [
      { time: "12:00", percentage: "-20" },
      { time: "12:30", percentage: "-20" },
      { time: "13:00", percentage: "-25" },
      { time: "13:30", percentage: "-25" },
      { time: "18:30", percentage: "-20" },
      { time: "19:00", percentage: "-20" },
      { time: "19:30", percentage: "-20" },
      { time: "20:00", percentage: "-30" },
    ],
  });

  const toggleHours = () => showHours = !showHours;

  const closeHours = () => showHours = false;
</script>
  
<style scoped>
  /* Tooltip-like floating opening hours */
  .opening-hours-tooltip {
    position: absolute;
    top: 110%;
    width: 300px;
    z-index: 1050;
    border: 1px solid #ddd;
  }

  /* Fade animation for the tooltip */
  .opening-hours-tooltip-enter-active,
  .opening-hours-tooltip-leave-active {
    transition: opacity 0.3s ease-in-out;
  }
  .opening-hours-tooltip-enter,
  .opening-hours-tooltip-leave-to {
    opacity: 0;
  }

  .img-thumbnail {
    width: 60px;
    height: 60px;
    object-fit: cover;
    cursor: pointer;
  }
  
  .discount-badge {
    min-width: 55px;
  }
</style>
  