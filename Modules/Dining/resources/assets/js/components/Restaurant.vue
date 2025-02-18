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

        <!-- Recommended Menu Section -->
        <div class="mt-4 p-3">
          <h5 class="fw-bold">Recommended Menu</h5>
          <p class="text-muted small">Promotion cannot be combined with other in-house offers</p>
          <p v-for="item in restaurant.recommendedMenu" :key="item">
            {{ item }}
          </p>
        </div>

        <!-- Restaurant Details Section -->
        <div class="mt-4 p-3">
          <h5 class="fw-bold">About {{ restaurant.name }}</h5>
          <p class="text-muted">{{ restaurant.description }}</p>

          <h6 class="fw-bold mt-3">Specialties</h6>
          <ul>
            <li v-for="specialty in restaurant.specialties" :key="specialty">{{ specialty }}</li>
          </ul>

          <h6 class="fw-bold mt-3">Services Offered</h6>
          <div class="d-flex flex-wrap gap-2">
            <span v-for="service in restaurant.services" :key="service" class="badge bg-secondary">
              {{ service }}
            </span>
          </div>

          <h6 class="fw-bold mt-3">Dining Experience</h6>
          <p>{{ restaurant.diningExperience }}</p>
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

            <hr />

            <!-- Menu Section -->
            <h5 class="fw-bold">Menu Options</h5>
            <ul class="list-group">
              <li v-for="item in restaurant.menu" :key="item.name" class="list-group-item d-flex justify-content-between">
                {{ item.name }}
                <strong>{{ item.price }}</strong>
              </li>
            </ul>

            <hr />

            <!-- Reviews & Ratings -->
            <h5 class="fw-bold">Reviews & Ratings</h5>
            <Rating v-model="restaurant.rating" readonly :cancel="false" />
            <ul class="list-group mt-2">
              <li v-for="review in restaurant.reviews" :key="review.user" class="list-group-item">
                <strong>{{ review.user }}</strong>: {{ review.comment }}
                <Rating v-model="review.rating" readonly :cancel="false" class="ms-2" />
              </li>
            </ul>
          </div>
        </div>
      </div>
    </div>

    <!-- Nearby Restaurants Section Moved Below -->
    <div class="mt-4 px-3">
      <h5 class="fw-bold">Here & Now: Nearby Restaurants</h5>
      <div class="row">
        <div v-for="nearby in nearbyRestaurants" :key="nearby.name" class="col-md-4">
          <div class="card shadow-sm p-3 rounded">
            <img :src="nearby.image" class="card-img-top rounded" alt="Nearby Restaurant" />
            <div class="card-body">
              <h6 class="fw-bold">{{ nearby.name }}</h6>
              <p class="text-muted small">
                ⭐ {{ nearby.rating }} · {{ nearby.reservations }} reservations
                <span v-for="i in nearby.priceCategory" :key="i" class="text-warning">$</span>
                <span v-for="i in 5 - nearby.priceCategory" :key="'gray' + i" class="text-secondary">$</span>
              </p>

              <!-- Discount Time Slots -->
              <div class="d-flex flex-wrap gap-2">
                <div
                  v-for="discount in nearby.discounts"
                  :key="discount.time"
                  class="discount-badge bg-danger text-white p-2 text-center rounded"
                >
                  <small>{{ discount.time }}</small><br />
                  <strong>{{ discount.percentage }}</strong>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
  import { ref, onMounted } from "vue";
  import Rating from "primevue/rating";
  import DatePicker from "primevue/datepicker";
  import Button from "primevue/button";
  import InputNumber from "primevue/inputnumber";
  import Tag from "primevue/tag";

  const guests = ref(2);
  const selectedDate = ref(new Date().toISOString().slice(0, 10));
  const showHours = ref(false);
  const userLocation = ref({ lat: null, lng: null });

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
    description: "Crossroads Buffet offers an exquisite dining experience with an international selection of dishes.",
    specialties: ["Seafood", "Steak", "Vegetarian Options", "Desserts"],
    services: ["Dine-In", "Takeaway", "Delivery", "Outdoor Seating"],
    diningExperience: "Enjoy a cozy and elegant atmosphere with a selection of premium wines and live music.",  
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
    ],
    menu: [
      { name: "Grilled Salmon", price: "₱550" },
      { name: "Beef Steak", price: "₱850" },
    ],
    rating: 4.5,
    reviews: [
      { user: "John Doe", comment: "Great food!", rating: 5 },
      { user: "Jane Smith", comment: "Loved the steak!", rating: 4 },
    ],
    recommendedMenu: [
      "Lunch Buffet (Eve & PH, 12pm to 2:30pm)",
      "Lunch Buffet (Mon - Fri, 12pm to 2:30pm)",
      "Lunch Buffet (Sat, 12pm to 2:30pm)",
      "Sunday Brunch (12pm to 2:30pm)"
    ],
  });

  const nearbyRestaurants = ref([
    {
      name: "Dolor Sit Eatery",
      image: "https://masaya-staging.s3.ap-southeast-1.amazonaws.com/hotel_images/HujY6TktwNqXKtMLTixt9hQbX0D2OuL7qwaBA5jf.jpg",
      rating: 4.1,
      reservations: "8.2k",
      priceCategory: 3,
      discounts: [
        { time: "18:00", percentage: "-20%" },
        { time: "19:00", percentage: "-30%" },
        { time: "20:00", percentage: "-30%" }
      ]
    },
    {
      name: "Lorem Ipsum Diner",
      image: "https://masaya-staging.s3.ap-southeast-1.amazonaws.com/hotel_images/HujY6TktwNqXKtMLTixt9hQbX0D2OuL7qwaBA5jf.jpg",
      rating: 4.3,
      reservations: "6.5k",
      priceCategory: 4,
      discounts: [
        { time: "17:30", percentage: "-15%" },
        { time: "18:30", percentage: "-25%" },
        { time: "20:00", percentage: "-35%" }
      ]
    },
    {
      name: "Consectetur Grill",
      image: "https://masaya-staging.s3.ap-southeast-1.amazonaws.com/hotel_images/HujY6TktwNqXKtMLTixt9hQbX0D2OuL7qwaBA5jf.jpg",
      rating: 4.5,
      reservations: "10.3k",
      priceCategory: 5,
      discounts: [
        { time: "16:00", percentage: "-10%" },
        { time: "18:00", percentage: "-20%" },
        { time: "19:30", percentage: "-40%" }
      ]
    }
  ]);

  const toggleHours = () => (showHours.value = !showHours.value);
  const closeHours = () => (showHours.value = false);

  const getLocation = () => {
    navigator.geolocation.getCurrentPosition((position) => {
      userLocation.value.lat = position.coords.latitude;
      userLocation.value.lng = position.coords.longitude;
    });
  };

  onMounted(getLocation);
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
