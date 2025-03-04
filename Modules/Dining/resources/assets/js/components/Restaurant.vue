<template>
  <div class="container my-4 position-relative" @click="closeHours">
    <div class="row">
      <!-- Left Side: Restaurant Images & Details -->
      <div class="col-md-8">
        <!-- Image Gallery -->
        <ImageSlider :images="images" />

        <div class="bg-white p-4 mt-3">
          <!-- About Section -->
          <h5>About</h5>
          <p>{{ restaurant.street_address }}, {{ restaurant.city }}, {{ restaurant.country.name }}</p>

          <!-- Google Map -->
          <iframe
            :src="`https://www.google.com/maps?q=${restaurant.latitude},${restaurant.longitude}&output=embed`"
            width="100%" height="300" class="rounded shadow-sm"
            frameborder="0" allowfullscreen
          ></iframe>

          <hr />

          <!-- Description -->
          <h5>Description</h5>
          <p>{{ restaurant.description }}</p>

          <hr />

          <!-- Facilities -->
          <h5>Facilities</h5>
          <p>✅ Child Friendly</p>
          <p>✅ Accepts Credit Cards</p>
          <p>✅ WiFi</p>
          <p>✅ Private Dining Area</p>

          <hr />

          <!-- Cuisines -->
          <h5>Cuisines</h5>
          <div class="d-flex flex-wrap gap-2">
            <p>{{ restaurant.cuisines?.join(', ') || 'No cuisines available' }}</p>
          </div>

          <hr />

          <!-- Cuisines -->
          <h5>Atmosphere</h5>
          <div class="d-flex flex-wrap gap-2">
            <p>Casual Dining, Family Friendly</p>
          </div>

          <hr />

          <!-- Cuisines -->
          <h5>Spoken Language</h5>
          <div class="d-flex flex-wrap gap-2">
            <p>English</p>
          </div>

          <hr />

          <!-- Cuisines -->
          <h5>Payment Options</h5>
          <div class="d-flex flex-wrap gap-2">
            <p>Mastercard, Visa</p>
          </div>
        </div>

        <div class="bg-white p-4 mt-3">
          <!-- Recommended Menu -->
          <h5>Recommended Menu</h5>
          <div class="text-muted small">Promotion cannot be combined with other in-house offers</div>
          <div v-for="item in restaurant.menu" :key="item.id" class="d-flex justify-content-between">
            <span>{{ item.name }}</span>
            <strong>₱{{ item.price }}</strong>
          </div>
        </div>
      </div>

      <!-- Right Side: Restaurant Info & Booking -->
      <div class="col-md-4">
        <div class="card shadow-sm p-3">
          <img :src="restaurant.image" class="card-img-top rounded" alt="Restaurant Image" />

          <div class="card-body">
            <h4 class="fw-bold">{{ restaurant.name }}</h4>
            <p class="text-muted">{{ restaurant.street_address }}, {{ restaurant.city }}, {{ restaurant.country.name }}</p>

            <!-- Cuisine Type and Price Range -->
            <p>
              <span class="text-muted small">{{ restaurant.city }}</span> · 
              <span class="text-muted small">{{ restaurant.cuisines[0] }}</span> · 
              <span v-for="i in restaurant.priceCategory" :key="i" class="text-warning">$</span>
              <span v-for="i in 5 - restaurant.priceCategory" :key="'gray' + i" class="text-secondary">$</span>
            </p>

            <!-- Operating Hours Dropdown -->
            <div class="mb-3 position-relative">
              <button class="btn btn-outline-secondary dropdown-toggle" type="button" @click.stop="toggleHours">
                Operating Hours
              </button>

              <!-- Floating Operating Hours Tooltip -->
              <div v-if="showHours" class="operating-hours-tooltip shadow-lg p-3 bg-white rounded">
                <h6 class="text-center mb-2">Operating Hours</h6>
                <ul class="list-unstyled mb-0">
                  <li v-for="schedule in restaurant.schedules" :key="day" class="d-flex justify-content-between">
                    <strong>{{ schedule.days }}:</strong> {{ schedule.opening_times }} - {{ schedule.closing_times }}
                  </li>
                </ul>
              </div>
            </div>

            <!-- Discount -->
            <div class="text-center my-3">
              <p class="fw-bold">50% OFF</p>
              <h2 class="fw-bold">₱2500</h2>
            </div>

            <!-- Booking Button -->
            <Button label="Buy Voucher" icon="pi pi-calendar" class="w-100 mt-3" @click="redirectToVouchers" />
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
  import { ref, computed, onMounted } from "vue";
  import ImageSlider from './ui/ImageSlider.vue';
  import moment from "moment";
  import Rating from "primevue/rating";

  const props = defineProps({
    restaurant: Object,
  });

  const restaurant = computed(() => {
    if (!props.restaurant) return {};

    return {
      ...props.restaurant,
      schedules: props.restaurant.schedules?.map(schedule => ({
        ...schedule,
        opening_times: moment(schedule.opening_times, "HH:mm:ss").format("hh:mm A"),
        closing_times: moment(schedule.closing_times, "HH:mm:ss").format("hh:mm A"),
      })) || [],
      cuisines: [...new Set(props.restaurant.menu.flatMap(item => item.categories))],
       // Temporary fix for the missing colums
      reviews: [],
      rating: 0,
      priceCategory: Math.floor(Math.random() * 5) + 1,
    };
  });

  const showHours = ref(false);
  const userLocation = ref({ lat: null, lng: null });
  const images = ref([
    "https://masaya-staging.s3.ap-southeast-1.amazonaws.com/hotel_images/x7ouh4PpuoscJHqyeuYmhOanvXw6V9UfaPKrcHyn.jpg",
    "https://masaya-staging.s3.ap-southeast-1.amazonaws.com/hotel_images/rFC18tz0Q1hacCppSUUXQXlrPGAMrrbyYSJWXEHA.jpg",
    "https://masaya-staging.s3.ap-southeast-1.amazonaws.com/hotel_images/p1na7UmIow8zvVsvHprBOBGPa2h95iXSaYshtmhS.jpg",
    "https://masaya-staging.s3.ap-southeast-1.amazonaws.com/hotel_images/sRRJ6AmvFguffdMw00tAAWQRXMKpOiqGu3z47q24.jpg",
    "https://masaya-staging.s3.ap-southeast-1.amazonaws.com/hotel_images/HujY6TktwNqXKtMLTixt9hQbX0D2OuL7qwaBA5jf.jpg",
  ]);

  const toggleHours = () => (showHours.value = !showHours.value);
  const closeHours = () => (showHours.value = false);

  const redirectToVouchers = () => {
    window.location.href = `${window.location.pathname}/vouchers`;
  }

  const getLocation = () => {
    navigator.geolocation.getCurrentPosition((position) => {
      userLocation.value.lat = position.coords.latitude;
      userLocation.value.lng = position.coords.longitude;
    });
  };

  onMounted(getLocation);
</script>

<style scoped>
  .dropdown-toggle {
    background-color: #ffdf82 !important;
  }

  /* Tooltip-like floating operating hours */
  .operating-hours-tooltip {
    position: absolute;
    top: 110%;
    width: 300px;
    z-index: 1050;
    border: 1px solid #ddd;
  }

  /* Fade animation for the tooltip */
  .operating-hours-tooltip-enter-active,
  .operating-hours-tooltip-leave-active {
    transition: opacity 0.3s ease-in-out;
  }
  
  .operating-hours-tooltip-enter,
  .operating-hours-tooltip-leave-to {
    opacity: 0;
  }

  .badge {
    font-size: 14px;
    padding: 6px 10px;
  }
</style>
