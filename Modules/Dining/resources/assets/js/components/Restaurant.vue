<template>
  <div class="container my-4 position-relative" @click="closeHours">
    <div class="row">
      <!-- Left Side: Restaurant Images & Details -->
      <div class="col-md-8">
        <!-- Image Gallery -->
        <ImageSlider
          :images="Array.isArray(restaurant.restaurant_images) && restaurant.restaurant_images.length > 0 ? restaurant.restaurant_images : []" />

        <div class="bg-white p-4 mt-3">
          <!-- About Section -->
          <h5>{{ props.translations?.about || 'About' }}</h5>
          <hr />

          <!-- Description -->
          <h5>{{ props.translations?.description || 'Description' }}</h5>
          <!-- <p>{{ restaurant.description }}</p> -->
          <div class="pt-2" v-html="restaurant.description"></div>

          <p class="pt-2">
            {{ restaurant.street_address }}, {{ restaurant.city }}, {{ restaurant.country.name }}
            <span class="copy-address" @click="copyToClipboard">
              <i class="pi pi-copy"></i> {{ props.translations?.copy_address || 'Copy Address' }}
            </span>
          </p>

          <div id="map" style="height: 500px; width: 100%;"></div>

          <hr />

          <!-- Operating Hours Dropdown -->
          <h5>{{ props.translations?.operating_hours || 'Operating Hours' }}</h5>
          <div v-for="(schedule, key) in restaurant.schedules" :key="key" class="d-flex justify-content-between">
            <strong>{{ schedule.days }}:</strong> {{ schedule.opening_times }} - {{ schedule.closing_times }}
          </div>

          <hr />

          <!-- Facilities -->
          <h5>{{ props.translations?.facilities || 'Facilities' }}</h5>
          <p>✅ {{ props.translations?.child_friendly || 'Child Friendly' }}</p>
          <p>✅ {{ props.translations?.accepts_credit_cards || 'Accepts Credit Cards' }}</p>
          <p>✅ {{ props.translations?.wifi || 'WiFi' }}</p>
          <p>✅ {{ props.translations?.private_dining_area || 'Private Dining Area' }}</p>

          <hr />
          <div v-if="restaurant.termsAndConditions">
            <h5>{{ props.translations?.terms_and_conditions || 'Terms And Conditions' }}</h5>
            <div class="pt-2" v-html="restaurant.termsAndConditions"></div>
          </div>

          <hr />

          <!-- Cuisines -->
          <h5>{{ props.translations?.cuisines || 'Cuisines' }}</h5>
          <div class="d-flex flex-wrap gap-2">
            <p>{{ restaurant.cuisines?.join(', ') || (props.translations?.no_cuisines_available || 'No cuisines available') }}</p>
          </div>

          <hr />

          <!-- Cuisines -->
          <h5>{{ props.translations?.atmosphere || 'Atmosphere' }}</h5>
          <div class="d-flex flex-wrap gap-2">
            <p>{{ props.translations?.casual_dining || 'Casual Dining' }}, {{ props.translations?.family_friendly ||
              'Family Friendly' }}</p>
          </div>

          <hr />

          <!-- Cuisines -->
          <h5>{{ props.translations?.spoken_language || 'Spoken Language' }}</h5>
          <div class="d-flex flex-wrap gap-2">
            <p>{{ props.translations?.english || 'English' }}</p>
          </div>

          <hr />

          <!-- Cuisines -->
          <h5>{{ props.translations?.payment_options || 'Payment Options' }}</h5>
          <div class="d-flex flex-wrap gap-2">
            <p>{{ props.translations?.mastercard_visa || 'Mastercard, Visa' }}</p>
          </div>
        </div>

        <!-- <div class="bg-white p-4 mt-3">
          !-- Recommended Menu --
          <h5>Recommended Menu</h5>
          <div class="text-muted small">Promotion cannot be combined with other in-house offers</div>
          <div v-for="item in restaurant.menus" :key="item.id" class="d-flex justify-content-between">
            <span>{{ item.name }}</span>
            <strong>₱{{ item.price }}</strong>
          </div>
        </div> -->
      </div>

      <!-- Right Side: Restaurant Info & Booking -->
      <div class="col-md-4">
        <div class="card shadow-sm p-3">
          <img :src="restaurant.restaurant_image" class="card-img-top rounded" alt="Restaurant Image" />

          <div class="card-body">
            <h4 class="fw-bold">{{ restaurant.name }}</h4>
            <p class="text-muted">{{ restaurant.street_address }}, {{ restaurant.city }}, {{ restaurant.country.name }}
            </p>

            <!-- Cuisine Type and Price Range -->
            <div class="d-flex justify-content-between">
              <span>
                <span v-if="restaurant.city" class="text-muted small">{{ restaurant.city }} · </span>
                <span v-if="restaurant.cuisines[0]" class="text-muted small">{{ restaurant.cuisines[0] }} · </span>
                <span v-for="i in restaurant.priceCategory" :key="i" class="text-warning">$</span>
                <span v-for="i in 5 - restaurant.priceCategory" :key="'gray' + i" class="text-secondary">$</span>
              </span>

              <!-- <span><Rating v-model="restaurant.rating" :cancel="false" /></span> -->
            </div>

            <!-- Discount -->
            <div class="my-3">
              <!-- Voucher Selection -->
              <div class="voucher-list">
                <label class="fw-bold">{{ props.translations?.select_a_voucher || 'Select a Voucher:' }}</label>
                <select v-model="selectedVoucher" class="form-select">
                  <option :value="null" disabled>{{ props.translations?.select_a_voucher || 'Select a voucher' }}
                  </option>
                  <option v-for="(voucher, key) in restaurant.vouchers" :key="key" :value="voucher">
                    {{ voucher.name }} -
                    {{ voucher.discount_type === 'percentage' ? `${voucher.discount_value}% OFF` :
                      `${voucher.discount_value} OFF` }}
                    ({{ formatPrice(voucher.selling_price) }})
                  </option>
                </select>
              </div>

              <h2 class="fw-bold text-center mt-3">{{ formatPrice(selectedVoucher ? selectedVoucher.selling_price : 0)
              }}</h2>
            </div>

            <!-- Booking Button -->
            <Button v-if="isLoggedIn"
              style="background-color: #f614cd; border-color: #f614cd; text-transform: uppercase"
              class="btn btn-primary w-100" :loading="loading" :disabled="!selectedVoucher || loading"
              @click="buyVoucher()">
              {{ props.translations?.buy_voucher || 'Buy Voucher' }}
            </Button>
            <Button v-else data-bs-toggle="modal" data-bs-target="#loginModal"
              style="background-color: #f614cd; border-color: #f614cd" class="btn btn-primary w-100"
              :disabled="!selectedVoucher">
              {{ props.translations?.buy_voucher || 'Buy Voucher' }}
            </Button>

            <div v-if="errorMessage" class="alert alert-danger mt-2">
              {{ errorMessage }}
            </div>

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
import axios from "axios";
import { useToast } from 'primevue/usetoast';

const toast = useToast();
const props = defineProps({
  user: Object,
  restaurant: Object,
  currency: {
    type: String,
    default: 'PHP'
  },
  translations: Object
});
const errorMessage = ref(null);
const selectedVoucher = ref(null);
const loading = ref(false);
const map = ref(null);
const marker = ref(null);
const geocoder = ref(null);


const isLoggedIn = computed(() => props.user && Object.keys(props.user).length > 0);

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

const buyVoucher = async () => {
  loading.value = true;
  try {
    const { data } = await axios.post(`/api/v1/dining/voucher/buy`, { voucherId: selectedVoucher.value.id });

    if (data.status === 'error') {
      errorMessage.value = data.message;
      return;
    }
    window.location.href = data.checkout_url;
  } catch (error) {
    const { response: { data } } = error;
    toast.add({ severity: 'error', summary: 'Error', detail: data.message, life: 3000 });
  }
  loading.value = false;
}

// Function to format price to PHP currency (₱)
const formatPrice = (value) => {
  return new Intl.NumberFormat("en-PH", {
    style: "currency",
    currency: props.currency
  }).format(value);
};


const copyToClipboard = async () => {
  try {
    await navigator.clipboard.writeText(`${restaurant.value.street_address}, ${restaurant.value.city}, ${restaurant.value.country.name}`);
    alert(props.translations?.address_copied || "Address copied to clipboard!");
  } catch (err) {
    console.error("Failed to copy address:", err);
  }
};

const initMap = () => {
  if (!window.google || !window.google.maps) {
    console.error("Google Maps JS API not loaded.");
    return;
  }

  const defaultLatLng = { lat: 14.5995, lng: 120.9842 }; // Manila

  geocoder.value = new google.maps.Geocoder();

  map.value = new google.maps.Map(document.getElementById("map"), {
    center: defaultLatLng,
    zoom: 12,
    zoomControl: true,
  });

  marker.value = new google.maps.Marker({
    map: map.value,
    position: defaultLatLng,
    draggable: true,
  });


  setMapLocationByAddress(restaurant.value.street_address);
}

const setMapLocationByAddress = (address) => {
  const geocoder = new google.maps.Geocoder();

  geocoder.geocode({ address }, function (results, status) {
    if (status === "OK" && results[0]) {
      const location = results[0].geometry.location;
      const lat = location.lat();
      const lng = location.lng();

      map.value.setCenter(location);
      marker.value.setPosition(location);

      document.getElementById("latitude").value = lat;
      document.getElementById("longitude").value = lng;

      console.log("Geocoded to:", lat, lng);
    } else {
      console.error("Geocode was not successful:", status);
    }
  });
}

const loadGoogleMaps = (callback) => {
  if (window.google && window.google.maps) {
    callback();
    return;
  }

  const script = document.createElement('script');
  script.src = 'https://maps.googleapis.com/maps/api/js?key=AIzaSyD5jFSnFBZBdMJQCQPcyHwGfB5o5AHhxvI&libraries=places';
  script.async = true;
  script.defer = true;
  script.onload = callback;
  document.head.appendChild(script);
}


onMounted(() => {
  loadGoogleMaps(initMap);
})

</script>

<style scoped>
.form-select {
  padding: 10px;
  font-size: 16px;
  border-radius: 8px;
  border: 2px solid #ccc;
}

.form-select:focus {
  border-color: #e91e63;
  /* Highlight on focus */
  outline: none;
}

.copy-address {
  display: flex;
  align-items: center;
  cursor: pointer;
  font-size: 16px;
  color: #333;
}

.copy-address:hover {
  color: #007bff;
}

.copy-address i {
  margin-right: 8px;
  font-size: 18px;
}

.badge {
  font-size: 14px;
  padding: 6px 10px;
}
</style>
